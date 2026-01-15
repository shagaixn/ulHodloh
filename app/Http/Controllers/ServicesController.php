<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;


class ServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Services хуудас харуулах
        return view('service.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Шинэ service үүсгэх form
        return view('.service.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Хүсэлтээр ирсэн мэдээллийг хадгалах
        // Жишээ нь:
        // Service::create($request->all());

        return redirect()->route('service.index')->with('success', 'Service амжилттай нэмэгдлээ!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Нэг service-ийн дэлгэрэнгүйг үзүүлэх
        // $service = Service::findOrFail($id);
        // return view('services.show', compact('service'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Service засах form
        // $service = Service::findOrFail($id);
        // return view('admin.services.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Service мэдээлэл шинэчлэх
        // $service = Service::findOrFail($id);
        // $service->update($request->all());

        return redirect()->route('service.index')->with('success', 'Service шинэчлэгдлээ!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Service устгах
        // Service::destroy($id);
        return redirect()->route('service.index')->with('success', 'Service устлаа!');
    }
}
