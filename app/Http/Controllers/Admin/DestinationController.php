<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Destination;
use App\Models\Trip;

class DestinationController extends Controller
{
    public function index()
    {
        $destinations = Destination::all();
        return view('admin.destinations.index', ['destinations' => $destinations]);
    }

    public function create()
    {
        $trips = Trip::all();
        return view('admin.destinations.create', ['trips' => $trips]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'trip_id' => 'required|exists:trips,id',
        ]);

        Destination::create($validated);
        return redirect('/admin/destinations')->with('status', 'Destination créée !');
    }

    public function edit(string $id)
    {
        $destination = Destination::findOrFail($id);
        $trips = Trip::all();
        return view('admin.destinations.edit', compact('destination', 'trips'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'name' => 'required',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'trip_id' => 'required|exists:trips,id',
        ]);

        Destination::findOrFail($id)->update($validated);
        return redirect('/admin/destinations')->with('status', 'Destination modifiée !');
    }

    public function destroy(string $id)
    {
        Destination::findOrFail($id)->delete();
        return redirect('/admin/destinations')->with('status', 'Destination supprimée !');
    }
}