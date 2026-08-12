<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => fake()->randomFloat(2, 5, 100),
            'method' => fake()->randomElement(['carte', 'especes', 'mobile_money']),
            'status' => 'en_attente',
            'transaction_ref' => fake()->uuid(),
            'paid_at' => null,
        ];
    }
}
