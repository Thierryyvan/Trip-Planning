<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Destination;
use App\Models\Activity;
use Illuminate\Support\Facades\Auth;

class UserActivityController extends Controller
{
    public function create(string $trip, string $destination)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        $destination = Destination::where('trip_id', $trip->id)->findOrFail($destination);
        return view('my-trips.activities.create', compact('trip', 'destination'));
    }

    public function store(Request $request, string $trip, string $destination)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        $destination = Destination::where('trip_id', $trip->id)->findOrFail($destination);

        $validated = $request->validate([
            'title' => 'required',
            'day' => 'nullable|date',
            'duration_minutes' => 'nullable|integer',
            'price_per_person' => 'required|numeric|min:0',
        ]);

        $validated['destination_id'] = $destination->id;
        Activity::create($validated);

        return redirect('/my-trips/' . $trip->id)->with('status', 'Activité ajoutée !');
    }

    public function destroy(string $trip, string $destination, string $activity)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        $destination = Destination::where('trip_id', $trip->id)->findOrFail($destination);
        Activity::where('destination_id', $destination->id)->findOrFail($activity)->delete();
        return redirect('/my-trips/' . $trip->id)->with('status', 'Activité supprimée !');
    }
}