<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'starts_at',
        'ends_at',
        'people_count',
        'user_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
    public function destinations(): HasMany
    {
        return $this->hasMany(Destination::class);
    }
    public function transports(): HasMany
    {
        return $this->hasMany(Transport::class);
    }

    // Methode carbon pour calculer la date
    public function getDurationAttribute(): int
    {
        return \Carbon\Carbon::parse($this->starts_at)->diffInDays($this->ends_at);
    }

    public function getImageUrlAttribute(): string
    {
    //On va recuperer le nom de la première destination du trip puis retourner une
    //une image qui corespond, sinon on utilise travel.
    //On pourra avoir accès à l'URL avec l'attribut Image_Url 
    $destination = $this->destinations->first()->name ?? 'travel';
    //withHeader permet d'ajouter des entêtes à ma requête adressée à unspalsh
     $response = \Illuminate\Support\Facades\Http::withHeaders([
     // Clé API récupérée depuis le fichier .env qui permet d'acceder au serveur de unsplash
        'Authorization' => 'Client-ID ' . env('UNSPLASH_ACCESS_KEY')
    ])->get('https://api.unsplash.com/search/photos', [
        'query'    => $destination,
        'per_page' => 1,
        'orientation' => 'landscape'
    ]);

    // Retourne l'image Unsplash ou Picsum par défaut
    //la methode json permet de parcourrir l'objet json recuperer/envoyer par unspalsh
    return $response->json('results.0.urls.regular')
        ?? "https://picsum.photos/seed/" . abs(crc32($destination)) . "/400/200";
    }

    public function totalCost(): int|float
    {
        $activitiesCost = 0;
        $accommodationsCost = 0;
        $transportsCost = 0;

        foreach ($this->destinations as $destination) {
            foreach ($destination->activities as $activity) {
                $activitiesCost += $activity->price_per_person * $this->people_count;
            }
            foreach ($destination->accommodations as $accommodation) {
                $accommodationsCost += $accommodation->price_per_night * $accommodation->nights;
            }
        }

        foreach ($this->transports as $transport) {
            if ($transport->pricing_type === 'per_person') {
                $transportsCost += $transport->price * $this->people_count;
            } else {
                $transportsCost += $transport->price;
            }
        }

        return $activitiesCost + $accommodationsCost + $transportsCost;
    }
    
}
