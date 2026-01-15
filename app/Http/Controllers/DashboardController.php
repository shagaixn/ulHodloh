<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Property;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth','verified']);
    }

    public function index()
    {
        $user = auth()->user();

        if ($user->role === 'admin') {
            $properties = Property::latest()->take(12)->get();
            $pendingCount = Property::where('approved', false)->count();
            return view('dashboard', compact('properties', 'pendingCount'));
        }

        $properties = Property::where('user_id', $user->id)->latest()->get();
        return view('dashboard', compact('properties'));
    }
}
