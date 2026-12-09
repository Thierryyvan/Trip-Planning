<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Destination;
use App\Models\Accommodation;
use Illuminate\Support\Facades\Auth;

class UserAccommodationController extends Controller
{
    public function create(string $trip, string $destination)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        $destination = Destination::where('trip_id', $trip->id)->findOrFail($destination);
        return view('my-trips.accommodations.create', compact('trip', 'destination'));
    }

    public function store(Request $request, string $trip, string $destination)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        $destination = Destination::where('trip_id', $trip->id)->findOrFail($destination);

        $validated = $request->validate([
            'title' => 'required',
            'nights' => 'required|integer|min:1',
            'price_per_night' => 'required|numeric|min:0',
            'capacity' => 'required|integer|min:1',
        ]);

        // Vérifier capacité
        if ($validated['capacity'] < $trip->people_count) {
            return back()->withErrors([
                'capacity' => "La capacité ({$validated['capacity']}) est insuffisante pour {$trip->people_count} personnes."
            ])->withInput();
        }

        $validated['destination_id'] = $destination->id;
        Accommodation::create($validated);

        return redirect('/my-trips/' . $trip->id)->with('status', 'Hébergement ajouté !');
    }

    public function destroy(string $trip, string $destination, string $accommodation)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        $destination = Destination::where('trip_id', $trip->id)->findOrFail($destination);
        Accommodation::where('destination_id', $destination->id)->findOrFail($accommodation)->delete();
        return redirect('/my-trips/' . $trip->id)->with('status', 'Hébergement supprimé !');
    }
}