<?php

namespace Database\Factories;

use App\Models\Hall;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Hall>
 */
class HallFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => 'Salle '.fake()->unique()->numberBetween(1, 20),
            'capacity' => fake()->numberBetween(40, 200),
            'screen_type' => fake()->randomElement(['standard', '3d', 'imax', '4dx']),
        ];
    }
}
