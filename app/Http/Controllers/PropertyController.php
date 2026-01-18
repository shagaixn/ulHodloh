<?php

namespace App\Http\Controllers;

use App\Models\Property;
use Illuminate\Http\Request;

class PropertyController extends Controller
{
    /**
     * Require authentication for create, edit, update, delete
     */
    public function __construct()
    {
        $this->middleware(['auth','role:agent'])->except(['index', 'show']);
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Property::where('approved', true);

        if ($q = $request->query('q')) {
            $query->where(function($sub) use ($q) {
                $sub->where('title', 'like', "%{$q}%")
                    ->orWhere('description', 'like', "%{$q}%")
                    ->orWhere('address', 'like', "%{$q}%");
            });
        }

        if ($city = $request->query('city')) {
            $query->where('city', $city);
        }

        if ($type = $request->query('property_type')) {
            $query->where('property_type', $type);
        }

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($min = $request->query('min_price')) {
            $query->where('price', '>=', $min);
        }

        if ($max = $request->query('max_price')) {
            $query->where('price', '<=', $max);
        }

        // Check if "show all" is requested
        $perPage = $request->query('show') === 'all' ? $query->count() : 6;
        $properties = $query->latest()->paginate($perPage)->withQueryString();

        return view('properties.index', compact('properties'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('properties.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Normalize status synonyms from older forms/inputs
        $input = $request->all();
        if (isset($input['status'])) {
            $statusMap = [
                'available' => 'for_sale',
                'rent' => 'for_rent',
                'pending' => 'for_sale',
            ];
            $input['status'] = $statusMap[$input['status']] ?? $input['status'];
            $request->merge(['status' => $input['status']]);
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'slug'          => 'required|string|unique:properties,slug',
            'price'         => 'required|numeric|min:0',
            'address'       => 'required|string|max:255',
            'city'          => 'required|string|max:100',
            'country'       => 'required|string|max:100',
            'beds'          => 'nullable|integer|min:0',
            'baths'         => 'nullable|integer|min:0',
            'area'          => 'nullable|numeric|min:0',
            'property_type' => 'nullable|in:apartment,house,villa,land,office',
            'status'        => 'nullable|in:for_sale,for_rent,sold,rented',
            'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description'   => 'nullable|string',
            'featured'      => 'nullable|boolean',
        ]);

        // Handle thumbnail upload
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $validated['user_id'] = auth()->id();

        // Auto-approve properties created through the public/agent form
        // so they appear immediately in listings (like unegui.mn behavior).
        $validated['approved'] = true;

        $property = Property::create($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Property created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Property $property)
    {
        return view('properties.show', compact('property'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Property $property)
    {
        return view('properties.edit', compact('property'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Property $property)
    {
        // Normalize status synonyms to match DB enum values
        $input = $request->all();
        if (isset($input['status'])) {
            $statusMap = [
                'available' => 'for_sale',
                'rent' => 'for_rent',
                'pending' => 'for_sale',
            ];
            $input['status'] = $statusMap[$input['status']] ?? $input['status'];
            $request->merge(['status' => $input['status']]);
        }

        $validated = $request->validate([
            'title'         => 'required|string|max:255',
            'slug'          => 'required|string|unique:properties,slug,' . $property->id . ',id',
            'price'         => 'required|numeric|min:0',
            'address'       => 'required|string|max:255',
            'city'          => 'required|string|max:100',
            'country'       => 'required|string|max:100',
            'beds'          => 'nullable|integer|min:0',
            'baths'         => 'nullable|integer|min:0',
            'area'          => 'nullable|numeric|min:0',
            'property_type' => 'nullable|string|max:100',
            'status'        => 'nullable|in:for_sale,for_rent,sold,rented',
            'thumbnail'     => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'description'   => 'nullable|string',
            'featured'      => 'nullable|boolean',
        ]);

        // Update thumbnail if new image uploaded
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        $property->update($validated);

        return redirect()
            ->route('properties.show', $property)
            ->with('success', 'Property updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Property $property)
    {
        $property->delete();

        return redirect()
            ->route('properties.index')
            ->with('success', 'Property deleted successfully!');
    }
}
