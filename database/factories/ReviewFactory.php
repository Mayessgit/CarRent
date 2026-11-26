<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Review;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'user_id' => fn (array $attributes) => Booking::find($attributes['booking_id'])?->user_id,
            'car_id' => fn (array $attributes) => Booking::find($attributes['booking_id'])?->car_id,
            'rating' => fake()->numberBetween(3, 5),
            'comment' => fake()->realText(180),
        ];
    }
}
