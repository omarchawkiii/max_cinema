<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Showtime;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'showtime_id' => Showtime::factory(),
            'promotion_id' => null,
            'booking_reference' => Str::upper(fake()->unique()->bothify('BK-########')),
            'total_amount' => fake()->randomFloat(2, 5, 100),
            'discount_amount' => 0,
            'status' => 'en_attente',
        ];
    }
}
