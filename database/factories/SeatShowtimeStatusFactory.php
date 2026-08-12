<?php

namespace Database\Factories;

use App\Models\Seat;
use App\Models\SeatShowtimeStatus;
use App\Models\Showtime;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<SeatShowtimeStatus>
 */
class SeatShowtimeStatusFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'showtime_id' => Showtime::factory(),
            'seat_id' => Seat::factory(),
            'status' => 'libre',
            'booking_id' => null,
        ];
    }
}
