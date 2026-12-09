<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use App\Models\Transport;
use Illuminate\Support\Facades\Auth;

class UserTransportController extends Controller
{
    public function create(string $trip)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        return view('my-trips.transports.create', ['trip' => $trip]);
    }

    public function store(Request $request, string $trip)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);

        $validated = $request->validate([
            'type' => 'required',
            'pricing_type' => 'required',
            'price' => 'required|numeric|min:0',
        ]);

        $validated['trip_id'] = $trip->id;
        Transport::create($validated);

        return redirect('/my-trips/' . $trip->id)->with('status', 'Transport ajouté !');
    }

    public function destroy(string $trip, string $transport)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($trip);
        Transport::where('trip_id', $trip->id)->findOrFail($transport)->delete();
        return redirect('/my-trips/' . $trip->id)->with('status', 'Transport supprimé !');
    }
}