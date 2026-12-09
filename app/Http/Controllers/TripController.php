<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;

class TripController extends Controller
{
    public function index() 
    {
        $query = request('q');
        
        $trips = Trip::with('destinations') 
            ->when($query, function($q) use ($query) {
            $q->where('title', 'like', '%' . $query . '%');
        })->get();

        return view('trips', ['trips' => $trips, 'query' => $query]);
    }
    
    public function show($id)
    {
        $trip = Trip::with('destinations')->findOrFail($id);
        return view('trips.show', ['trip' => $trip]);

    }
}
