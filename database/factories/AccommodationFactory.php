<?php

namespace Database\Factories;

use App\Models\Accommodation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Accommodation>
 */
class AccommodationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->company(),
            'nights' => $this->faker->numberBetween(1, 14),
            'price_per_night' => $this->faker->randomFloat(2, 30, 500),
            'capacity' => $this->faker->numberBetween(1, 8),
            'destination_id' => \App\Models\Destination::factory(),
        ];
    }
}
