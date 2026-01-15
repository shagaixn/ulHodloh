<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','role:admin']);
    }

    public function propertiesIndex()
    {
        $properties = Property::where('approved', false)->latest()->paginate(20);
        return view('admin.properties.index', compact('properties'));
    }

    public function create()
    {
        return view('admin.properties.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|unique:properties,slug',
            'price' => 'required|numeric|min:0',
            'address' => 'nullable|string|max:255',
            'city' => 'nullable|string|max:100',
            'country' => 'nullable|string|max:100',
            'beds' => 'nullable|integer|min:0',
            'baths' => 'nullable|integer|min:0',
            'area' => 'nullable|numeric|min:0',
            'property_type' => 'nullable|in:apartment,house,villa,land,office',
            'status' => 'nullable|in:for_sale,for_rent,sold,rented',
            'listing_type' => 'nullable|string',
            'garage' => 'nullable|string',
            'terrace' => 'nullable|string',
            'windows' => 'nullable|integer',
            'floor_type' => 'nullable|string',
            'roof_type' => 'nullable|string',
            'building_floor' => 'nullable|integer',
            'total_floors' => 'nullable|integer',
            'usage_type' => 'nullable|string',
            'building_material' => 'nullable|string',
            'building_status' => 'nullable|string',
            'building_age' => 'nullable|string',
            'inspection_center' => 'nullable|string',
            'has_house' => 'nullable|boolean',
            'payment_conditions' => 'nullable|array',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'main_image' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'floor_plan' => 'nullable|image|mimes:jpg,jpeg,png,pdf|max:4096',
            'images.*' => 'nullable|image|mimes:jpg,jpeg,png|max:4096',
            'video' => 'nullable|file|mimes:mp4,avi,mov|max:51200',
            'youtube_url' => 'nullable|url',
            'tiktok_url' => 'nullable|url',
            'virtual_tour_url' => 'nullable|url',
            'description' => 'nullable|string',
            'featured' => 'nullable|boolean',
            'approved' => 'nullable|boolean',
        ]);

        // Generate slug if not provided
        if (empty($validated['slug'])) {
            $validated['slug'] = \Illuminate\Support\Str::slug($validated['title']);
        }

        // Handle file uploads
        if ($request->hasFile('thumbnail')) {
            $validated['thumbnail'] = $request->file('thumbnail')->store('thumbnails', 'public');
        }

        if ($request->hasFile('main_image')) {
            $validated['main_image'] = $request->file('main_image')->store('main_images', 'public');
        }

        if ($request->hasFile('floor_plan')) {
            $validated['floor_plan'] = $request->file('floor_plan')->store('floor_plans', 'public');
        }

        if ($request->hasFile('video')) {
            $validated['video_url'] = $request->file('video')->store('videos', 'public');
        }

        $validated['user_id'] = auth()->id();
        // Admin-created properties default to approved
        $validated['approved'] = $validated['approved'] ?? true;

        $property = Property::create($validated);

        // Handle multiple images
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $image) {
                $path = $image->store('property_images', 'public');
                $property->images()->create(['image_path' => $path]);
            }
        }

        return redirect()->route('admin.properties.pending')->with('success', 'Property created successfully.');
    }

    public function approve(Property $property)
    {
        $property->update(['approved' => true]);
        return back()->with('success', 'Property approved.');
    }

    public function destroy(Property $property)
    {
        $property->delete();
        return back()->with('success', 'Property deleted.');
    }
}
