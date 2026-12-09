<?php

namespace Database\Factories;

use App\Models\Transport;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Transport>
 */
class TransportFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'type' => $this->faker->randomElement(['avion', 'train', 'voiture', 'bus', 'bateau']),
            'pricing_type' => $this->faker->randomElement(['par_personne', 'forfait']),
            'price' => $this->faker->numberBetween(20, 1000),
            'trip_id' => \App\Models\Trip::factory(),
        ];
    }
}
