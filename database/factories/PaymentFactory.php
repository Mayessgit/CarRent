<?php

namespace Database\Factories;

use App\Enums\PaymentStatus;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'amount' => fake()->randomFloat(2, 100, 2500),
            'payment_method' => fake()->randomElement(array_keys(Payment::METHODS)),
            'transaction_reference' => 'TX-'.Str::upper(Str::random(12)),
            'status' => PaymentStatus::Paid,
            'paid_at' => now(),
        ];
    }
}
