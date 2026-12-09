<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Trip;
use Illuminate\Support\Facades\Auth;

class TripController extends Controller
{
    /**
     * Affichage des trips
     */
    public function index()
    {
        $trips = \App\Models\Trip::all();
        return view ('admin.trips.index', ['trips' => $trips]);
    }

    /**
     * formulaire de création d'un voyage
     */
    public function create()
    {
        return view ('admin.trips.create');
    }

    /**
     * enregistrement d'un voyage 
     */
    public function store(Request $request)
    {
        $request = request()->validate([
            'title' => 'required|min:2',
            'description' => 'nullable',
            'starts_at' => 'required|date|after_or_equal:today',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'people_count' => 'required|integer|min:1',
        ]);

        $request['user_id'] = Auth::id(); // a revoir

        Trip::create($request);

        return redirect('/admin/trips')->with('status', 'Votre voyage a bien été crée !');
    }

    /**
     * Afficher un voyage
     */
    public function show(string $id)
    {
        $trip = Trip::findOrFail($id);
        return view ('trips.show', ['trip' => $trip]);

    }

    /**
     * formulaire de modification d'un voyage
     */
    public function edit(string $id)
    {
        $trip = \App\Models\Trip::findOrFail($id);
        return view ('admin.trips.edit', ['trip' => $trip]);
    }

    /**
     * mise a jour d'un voyage 
     */
    public function update(Request $request, string $id)
    {
        $request = request()->validate([
            'title' => 'required|min:2',
            'description' => 'nullable',
            'starts_at' => 'required|date|after_or_equal:today',
            'ends_at' => 'required|date|after_or_equal:starts_at',
            'people_count' => 'required|integer|min:1',
        ]);

        Trip::findOrFail($id)->update($request);

        return redirect('/admin/trips')->with('status', 'Votre voyage a bien été modifié !');
    }

    /**
     * supression d'un voyage
     */
    public function destroy(string $id)
    {
        Trip::findOrFail($id)->delete();
        return redirect ('/admin/trips')->with('status', 'Le voyage a bien été supprimé !');
    }

  public function generate(Request $request)
{
    // 1. Validate input
    $request->validate([
        'prompt' => 'required|string|max:500'
    ]);

    $prompt = $request->input('prompt');

    $response = \Illuminate\Support\Facades\Http::withHeaders([
        'Authorization' => 'Bearer ' . env('MISTRAL_API_KEY'),
        'Content-Type' => 'application/json',
    ])->post('https://api.mistral.ai/v1/chat/completions', [
        'model' => 'mistral-small-latest',
        'messages' => [[
            'role' => 'user',
            'content' => "Tu es un assistant de planification de voyages. À partir de cette description: \"$prompt\", génère un voyage en JSON avec exactement ces champs:
            {
                \"title\": \"titre du voyage\",
                \"description\": \"description courte\",
                \"starts_at\": \"2026-MM-DD\",
                \"ends_at\": \"2026-MM-DD\",
                \"people_count\": nombre
            }
            Réponds UNIQUEMENT avec le JSON, sans texte supplémentaire."
        ]],
    ]);

    // 2. Handle API failure
    $json = $response->json();
    $content = $json['choices'][0]['message']['content'] ?? null;

    if ($response->failed() || !$content) {
        return redirect()->back()->withErrors([
            'ai' => 'Erreur API Mistral'
        ]);
    }

    // 3. Clean and parse JSON
    $content = preg_replace('/```json\s*|\s*```/', '', $content);
    $trip = json_decode(trim($content), true);

    

    return redirect('/admin/trips/create')->with('ai_trip', $trip);
}
}
