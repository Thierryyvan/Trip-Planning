<?php

namespace Database\Factories;

use App\Models\Activity;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Activity>
 */
class ActivityFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => $this->faker->sentence(3),
            'day' => $this->faker->optional()->date(),
            'duration_minutes' => $this->faker->optional()->numberBetween(30, 400),
            'price_per_person' => $this->faker->randomFloat(2, 0, 200),
            'destination_id' => \App\Models\Destination::factory(),
        ];
    }
}
