<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use App\Models\Trip;
use App\Models\Accommodation;
use App\Models\Destination;
use App\Models\Transport;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Utilisateur admin
        \App\Models\User::factory()->create([
            'name' => 'admin',
            'email' => 'admin@example.com',
            'password' => bcrypt('adminadmin'),
            'is_admin' => true,
        ]);
        
        // Utilisateur test
        \App\Models\User::factory()->create([
            'name' => 'test',
            'email' => 'test@example.com',
            'password' => bcrypt('testtest'),
        ]);

        // Utilisateur test2
        \App\Models\User::factory()->create([
            'name' => 'test2',
            'email' => 'test2@example.com',
            'password' => bcrypt('testtest'),
        ]);

        // Données de test
        \App\Models\User::factory(2)->create()->each(function ($user) {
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
