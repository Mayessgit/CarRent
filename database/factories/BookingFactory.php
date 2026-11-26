<?php

namespace Database\Factories;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Booking>
 */
class BookingFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $start = now()->addDays(fake()->numberBetween(1, 30));
        $days = fake()->numberBetween(1, 10);
        $end = $start->copy()->addDays($days - 1);
        $pricePerDay = fake()->randomElement([85, 105, 130, 160, 210, 250]);
        $options = fake()->randomElement([0, 0, 25 * $days]);

        return [
            'user_id' => User::factory(),
            'car_id' => Car::factory(),
            'start_date' => $start->toDateString(),
            'end_date' => $end->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Tunis',
            'number_of_days' => $days,
            'price_per_day' => $pricePerDay,
            'options_price' => $options,
            'total_price' => ($days * $pricePerDay) + $options,
            'currency' => 'TND',
            'status' => BookingStatus::Pending,
            'notes' => null,
        ];
    }

    public function completed(): static
    {
        return $this->state(function () {
            $start = now()->subDays(fake()->numberBetween(40, 200));
            $days = fake()->numberBetween(2, 8);

            return [
                'start_date' => $start->toDateString(),
                'end_date' => $start->copy()->addDays($days - 1)->toDateString(),
                'number_of_days' => $days,
                'status' => BookingStatus::Completed,
            ];
        });
    }

    public function cancelled(): static
    {
        return $this->state(fn () => [
            'status' => BookingStatus::Cancelled,
            'cancelled_at' => now(),
        ]);
    }
}
