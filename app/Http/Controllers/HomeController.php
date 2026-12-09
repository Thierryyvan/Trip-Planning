<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index() 
    {
        // $trips = \App\Models\Trip::limit(3)->orderBy('starts_at', 'desc')->get();
        $trips = \App\Models\Trip::orderByDesc('starts_at')->take(3)->get();
        return view('home', ['trips' => $trips]);
    }
}
