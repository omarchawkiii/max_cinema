<?php

namespace Database\Factories;

use App\Models\Hall;
use App\Models\Movie;
use App\Models\Showtime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Showtime>
 */
class ShowtimeFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = fake()->dateTimeBetween('now', '+2 weeks');
        $end = (clone $start)->modify('+2 hours');

        return [
            'movie_id' => Movie::factory(),
            'hall_id' => Hall::factory(),
            'start_time' => $start,
            'end_time' => $end,
            'base_price' => fake()->randomFloat(2, 5, 20),
            'language_version' => fake()->randomElement(['VF', 'VOST']),
            'status' => 'programmee',
        ];
    }
}
