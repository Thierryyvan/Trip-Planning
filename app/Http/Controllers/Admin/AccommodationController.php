<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreAccommodationRequest;


class AccommodationController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $accommodations = \App\Models\Accommodation::all();
        return view('admin.accommodations.index', ['accommodations' => $accommodations]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $destinations = \App\Models\Destination::all();
        return view('admin.accommodations.create', ['destinations' => $destinations]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreAccommodationRequest $request)
    {
        \App\Models\Accommodation::create($request->validated());
        return redirect('/admin/accommodations')->with('status', 'Hébergement créé !');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $accommodation = \App\Models\Accommodation::findOrFail($id);
        $destinations = \App\Models\Destination::all();
        return view('admin.accommodations.edit', compact('accommodation', 'destinations'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'nights' => 'required|integer',
            'price_per_night' => 'required|numeric',
            'capacity' => 'required|integer',
            'destination_id' => 'required|exists:destinations,id',
        ]);

        \App\Models\Accommodation::findOrFail($id)->update($validated);
        return redirect('/admin/accommodations')->with('status', 'Hébergement modifié !');
    }

    public function destroy(string $id)
    {
        \App\Models\Accommodation::findOrFail($id)->delete();
        return redirect('/admin/accommodations')->with('status', 'Hébergement supprimé !');
    }
}
