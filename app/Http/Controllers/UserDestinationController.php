<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Destination;
use Illuminate\Support\Facades\Auth;

class UserDestinationController extends Controller
{
    public function create(string $trip)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        return view('my-trips.destinations.create', ['trip' => $trip]);
    }

    public function store(Request $request, string $trip)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);

        $validated = $request->validate([
            'name' => 'required',
            'starts_at' => 'required|date',
            'ends_at' => 'required|date|after_or_equal:starts_at',
        ]);

        $validated['trip_id'] = $trip->id;
        Destination::create($validated);

        return redirect('/my-trips/' . $trip->id)->with('status', 'Destination ajoutée !');
    }

    public function destroy(string $trip, string $destination)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        Destination::where('trip_id', $trip->id)->findOrFail($destination)->delete();
        return redirect('/my-trips/' . $trip->id)->with('status', 'Destination supprimée !');
    }
}