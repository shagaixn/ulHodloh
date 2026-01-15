<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class AboutController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // "About" хуудас харуулах
        return view('about.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Админд "About" мэдээлэл үүсгэх form (хэрэв хэрэгтэй бол)
        return view('about.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Хүсэлтээр ирсэн мэдээллийг хадгалах
        // Жишээ нь: About::create($request->all());
        return redirect()->route('about.index')->with('success', 'About мэдээлэл амжилттай нэмэгдлээ!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Нэг about мэдээлэл дэлгэрэнгүй үзүүлэх
        // $about = About::findOrFail($id);     
        // return view('about.show', compact('about'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Засах form
        // $about = About::findOrFail($id);
        // return view('admin.about.edit', compact('about'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // About мэдээлэл шинэчлэх
        // $about = About::findOrFail($id);
        // $about->update($request->all());
        return redirect()->route('about.index')->with('success', 'About мэдээлэл шинэчлэгдлээ!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // About устгах
        // About::destroy($id);
        return redirect()->route('about.index')->with('success', 'About мэдээлэл устлаа!');
    }
}
