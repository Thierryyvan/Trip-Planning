<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transport;
use App\Models\Trip;

class TransportController extends Controller
{
    public function index()
    {
        $transports = Transport::all();
        return view('admin.transports.index', ['transports' => $transports]);
    }

    public function create()
    {
        $trips = Trip::all();
        return view('admin.transports.create', ['trips' => $trips]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required',
            'pricing_type' => 'required',
            'price' => 'required|numeric|min:0',
            'trip_id' => 'required|exists:trips,id',
        ]);

        Transport::create($validated);
        return redirect('/admin/transports')->with('status', 'Transport créé !');
    }

    public function edit(string $id)
    {
        $transport = Transport::findOrFail($id);
        $trips = Trip::all();
        return view('admin.transports.edit', compact('transport', 'trips'));
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'type' => 'required',
            'pricing_type' => 'required',
            'price' => 'required|numeric|min:0',
            'trip_id' => 'required|exists:trips,id',
        ]);

        Transport::findOrFail($id)->update($validated);
        return redirect('/admin/transports')->with('status', 'Transport modifié !');
    }

    public function destroy(string $id)
    {
        Transport::findOrFail($id)->delete();
        return redirect('/admin/transports')->with('status', 'Transport supprimé !');
    }
}