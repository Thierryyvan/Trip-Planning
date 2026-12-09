<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Trip;
use Illuminate\Support\Facades\Auth;

class UserTripController extends Controller
{
    public function index()
    {
        $trips = Trip::where('user_id', Auth::id())->get();
        return view('my-trips.index', ['trips' => $trips]);
    }

    public function create()
    {
        return view('my-trips.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|min:2',
            'description' => 'nullable',
            'starts_at' => 'required|date|after_or_equal:today',
            'ends_at' => 'required|date|after_or_equal:starts_at|after_or_equal:today',
            'people_count' => 'required|integer|min:1',
        ]);

        $validated['user_id'] = Auth::id();

        Trip::create($validated);

        return redirect('/my-trips')->with('status', 'Voyage créé !');
    }

    public function show(string $id)
    {
        $trip = Trip::where('user_id', Auth::id())
            ->with(['destinations.activities', 'destinations.accommodations', 'transports'])
            ->findOrFail($id);
        return view('my-trips.show', ['trip' => $trip]);
    }

    public function edit(string $id)
    {
        $trip = Trip::where('user_id', Auth::id())->findOrFail($id);
        return view('my-trips.edit', ['trip' => $trip]);
    }

    public function update(Request $request, string $id)
    {
        $validated = $request->validate([
            'title' => 'required|min:2',
            'description' => 'nullable',
            'starts_at' => 'required|date|after_or_equal:today',
            'ends_at' => 'required|date|after_or_equal:starts_at|after_or_equal:today',
            'people_count' => 'required|integer|min:1',
        ]);

        Trip::where('user_id', Auth::id())->findOrFail($id)->update($validated);

        return redirect('/my-trips')->with('status', 'Voyage modifié !');
    }

    public function destroy(string $id)
    {
        Trip::where('user_id', Auth::id())->findOrFail($id)->delete();
        return redirect('/my-trips')->with('status', 'Voyage supprimé !');
    }

    public function generate(Request $request)
    {
        $prompt = $request->input('prompt');

        $response = \Illuminate\Support\Facades\Http::withHeaders([
            'Authorization' => 'Bearer ' . env('MISTRAL_API_KEY'),
            'Content-Type' => 'application/json',
        ])->post('https://api.mistral.ai/v1/chat/completions', [
            'model' => 'mistral-small-latest',
            'messages' => [
                [
                    'role' => 'user',
                    'content' => "Tu es un assistant de planification de voyages. À partir de cette description: \"$prompt\", génère un voyage complet en JSON avec exactement cette structure:
                    {
                        \"title\": \"titre du voyage\",
                        \"description\": \"description courte\",
                        \"starts_at\": \"2026-MM-DD\",
                        \"ends_at\": \"2026-MM-DD\",
                        \"people_count\": 2,
                        \"destinations\": [
                            {
                                \"name\": \"nom de la destination\",
                                \"starts_at\": \"2026-MM-DD\",
                                \"ends_at\": \"2026-MM-DD\",
                                \"activities\": [
                                    {
                                        \"title\": \"titre activité\",
                                        \"day\": \"2026-MM-DD\",
                                        \"duration_minutes\": 120,
                                        \"price_per_person\": 25.00
                                    }
                                ],
                                \"accommodations\": [
                                    {
                                        \"title\": \"nom hébergement\",
                                        \"nights\": 3,
                                        \"price_per_night\": 80.00,
                                        \"capacity\": 2
                                    }
                                ]
                            }
                        ],
                        \"transports\": [
                            {
                                \"type\": \"avion\",
                                \"pricing_type\": \"per_person\",
                                \"price\": 150.00
                            }
                        ]
                    }
                    Réponds UNIQUEMENT avec le JSON, sans texte supplémentaire."
                ]
            ],
        ]);

        $content = $response->json()['choices'][0]['message']['content'];
        $content = preg_replace('/```json\s*|\s*```/', '', $content);
        $content = trim($content);
        $data = json_decode($content, true);

        // Créer le voyage
        $trip = Trip::create([
            'title' => $data['title'],
            'description' => $data['description'],
            'starts_at' => $data['starts_at'],
            'ends_at' => $data['ends_at'],
            'people_count' => $data['people_count'],
            'user_id' => Auth::id(),
        ]);

        // Créer les destinations
        foreach ($data['destinations'] ?? [] as $destData) {
            $destination = \App\Models\Destination::create([
                'name' => $destData['name'],
                'starts_at' => $destData['starts_at'],
                'ends_at' => $destData['ends_at'],
                'trip_id' => $trip->id,
            ]);

            // Créer les activités
            foreach ($destData['activities'] ?? [] as $actData) {
                \App\Models\Activity::create([
                    'title' => $actData['title'],
                    'day' => $actData['day'],
                    'duration_minutes' => $actData['duration_minutes'],
                    'price_per_person' => $actData['price_per_person'],
                    'destination_id' => $destination->id,
                ]);
            }

            // Créer les hébergements
            foreach ($destData['accommodations'] ?? [] as $accData) {
                \App\Models\Accommodation::create([
                    'title' => $accData['title'],
                    'nights' => $accData['nights'],
                    'price_per_night' => $accData['price_per_night'],
                    'capacity' => $accData['capacity'],
                    'destination_id' => $destination->id,
                ]);
            }
        }

        // Créer les transports
        foreach ($data['transports'] ?? [] as $transData) {
            \App\Models\Transport::create([
                'type' => $transData['type'],
                'pricing_type' => $transData['pricing_type'],
                'price' => $transData['price'],
                'trip_id' => $trip->id,
            ]);
        }

        return redirect('/my-trips/' . $trip->id)->with('status', 'Voyage généré par IA !');
    }
}