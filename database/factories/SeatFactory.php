<?php

namespace Database\Factories;

use App\Models\Hall;
use App\Models\Seat;
use App\Models\SeatType;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Seat>
 */
class SeatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'hall_id' => Hall::factory(),
            'seat_type_id' => SeatType::factory(),
            'row' => fake()->randomLetter(),
            'number' => fake()->unique()->numberBetween(1, 500),
            'is_active' => true,
        ];
    }
}
