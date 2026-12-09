<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\StoreActivityRequest;
use App\Models\Activity;

class ActivityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $activities = \App\Models\Activity::all();
        return view('admin.activities.index', ['activities' => $activities]);

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $destinations = \App\Models\Destination::all();
        return view('admin.activities.create', ['destinations' => $destinations]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreActivityRequest $request)
    {
        Activity::create($request->validated());
        return redirect('/admin/activities')->with('status', 'Activité créée !');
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
        $activity = \App\Models\Activity::findOrFail($id);
        $destinations = \App\Models\Destination::all();
        return view('admin.activities.edit', compact('activity', 'destinations'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required',
            'day' => 'required|date',
            'duration_minutes' => 'nullable|integer',
            'price_per_person' => 'required|numeric|min:0',
            'destination_id' => 'required|exists:destinations,id',
        ]);

        \App\Models\Activity::findOrFail($id)->update($validated);
        return redirect('/admin/activities')->with('status', 'Activité modifiée !');
    }

    public function destroy(string $id)
    {
        \App\Models\Activity::findOrFail($id)->delete();
        return redirect('/admin/activities')->with('status', 'Activité supprimée !');
    }
}
