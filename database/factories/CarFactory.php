<?php

namespace Database\Factories;

use App\Enums\CarStatus;
use App\Models\Car;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Car>
 */
class CarFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $brand = fake()->randomElement(['Renault', 'Peugeot', 'Citroën', 'Volkswagen', 'Toyota', 'BMW', 'Mercedes', 'Audi', 'Ford']);
        $model = Str::upper(fake()->bothify('?#?#-###'));

        return [
            'brand' => $brand,
            'model' => $model,
            'year' => fake()->numberBetween(2019, (int) now()->format('Y')),
            'category_id' => Category::factory(),
            'description' => fake()->paragraph(4),
            'price_per_day' => fake()->randomElement([75, 85, 95, 110, 130, 160, 180, 210, 250, 300]),
            'currency' => 'TND',
            'transmission' => fake()->randomElement(array_keys(Car::TRANSMISSIONS)),
            'fuel_type' => fake()->randomElement(array_keys(Car::FUEL_TYPES)),
            'seats' => fake()->randomElement([2, 4, 5, 5, 5, 7]),
            'doors' => fake()->randomElement([3, 4, 5]),
            'registration_number' => Str::upper(fake()->bothify('### TUN ####')),
            'status' => CarStatus::Available,
            'main_image' => null,
        ];
    }

    public function rented(): static
    {
        return $this->state(fn () => ['status' => CarStatus::Rented]);
    }

    public function maintenance(): static
    {
        return $this->state(fn () => ['status' => CarStatus::Maintenance]);
    }
}
