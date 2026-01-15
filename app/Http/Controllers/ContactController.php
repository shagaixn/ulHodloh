<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display the contact page.
     */
    public function index()
    {
        // Contact хуудас харуулах
        return view('contact.index');
    }

    /**
     * Store a newly sent message.
     */
    public function store(Request $request)
    {
        // 1️⃣ Баталгаажуулалт
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'subject' => 'required',
            'message' => 'required',
        ]);

        // 2️⃣ Энд DB-д хадгалах эсвэл имэйл илгээх код бичиж болно
        // ContactMessage::create($request->all());
        // эсвэл Mail::to('admin@example.com')->send(new ContactMail($request->all()));

        return redirect()->route('contact.index')->with('success', 'Message sent successfully!');
    }
}
    