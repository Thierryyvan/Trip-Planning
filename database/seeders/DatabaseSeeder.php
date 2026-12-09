<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Correction sécurité : suppression des comptes de démonstration et mots de passe fixes du dépôt.
        // Les utilisateurs de test reçoivent désormais des mots de passe aléatoires non publiés.
        \App\Models\User::factory(2)
            ->state(fn () => ['password' => Hash::make(Str::random(40))])
            ->create()
            ->each(function ($user) {
                \App\Models\Trip::factory(5)->create(['user_id' => $user->id])->each(function ($trip) {
                    \App\Models\Destination::factory(rand(1, 3))->create(['trip_id' => $trip->id])->each(function ($destination) {
                        \App\Models\Activity::factory(rand(1, 5))->create(['destination_id' => $destination->id]);
                        \App\Models\Accommodation::factory(rand(0, 2))->create(['destination_id' => $destination->id]);
                    });
                    \App\Models\Transport::factory(rand(0, 2))->create(['trip_id' => $trip->id]);
                });
            });
    }
}
