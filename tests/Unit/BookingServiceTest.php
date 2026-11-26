<?php

namespace Tests\Unit;

use App\Enums\BookingStatus;
use App\Exceptions\BookingConflictException;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use InvalidArgumentException;
use Tests\TestCase;

class BookingServiceTest extends TestCase
{
    use RefreshDatabase;

    private BookingService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->service = app(BookingService::class);
    }

    private function car(float $price = 100): Car
    {
        return Car::factory()->create(['price_per_day' => $price, 'status' => 'available']);
    }

    public function test_days_are_counted_inclusively(): void
    {
        $this->assertSame(1, $this->service->daysBetween('2026-05-01', '2026-05-01'));
        $this->assertSame(3, $this->service->daysBetween('2026-05-01', '2026-05-03'));
        $this->assertSame(8, $this->service->daysBetween('2026-05-01', '2026-05-08'));
    }

    public function test_end_date_before_start_date_is_rejected(): void
    {
        $this->expectException(InvalidArgumentException::class);

        $this->service->daysBetween('2026-05-10', '2026-05-01');
    }

    public function test_price_is_computed_server_side_without_options(): void
    {
        $pricing = $this->service->calculatePrice($this->car(120), '2026-06-01', '2026-06-04');

        $this->assertSame(4, $pricing['days']);
        $this->assertEquals(480.0, $pricing['total_price']);
        $this->assertEquals(0.0, $pricing['options_price']);
    }

    public function test_per_day_options_are_multiplied_by_the_number_of_days(): void
    {
        $pricing = $this->service->calculatePrice(
            $this->car(50),
            '2026-06-01',
            '2026-06-02',
            ['insurance' => true]
        );

        $this->assertSame(2, $pricing['days']);
        $this->assertEquals(50.0, $pricing['options_price']); // assurance 25 TND/jour
        $this->assertEquals(150.0, $pricing['total_price']);
    }

    public function test_flat_options_are_charged_once(): void
    {
        $pricing = $this->service->calculatePrice(
            $this->car(50),
            '2026-06-01',
            '2026-06-05',
            ['child_seat' => true, 'additional_driver' => true]
        );

        // 5 jours * 50 = 250 ; siège 15 + conducteur 30 = 45
        $this->assertEquals(45.0, $pricing['options_price']);
        $this->assertEquals(295.0, $pricing['total_price']);
    }

    public function test_booking_creation_overrides_client_sent_amounts(): void
    {
        $user = User::factory()->create();
        $car = $this->car(90);

        $booking = $this->service->create($user, $car, [
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Sfax',
            'total_price' => 1,
            'price_per_day' => 1,
        ]);

        $this->assertSame(3, $booking->number_of_days);
        $this->assertEquals(270.0, (float) $booking->total_price);
        $this->assertEquals(90.0, (float) $booking->price_per_day);
        $this->assertSame(BookingStatus::Pending, $booking->status);
    }

    public function test_conflicting_periods_are_rejected(): void
    {
        $user = User::factory()->create();
        $car = $this->car(80);

        $start = now()->addDays(10);

        $this->service->create($user, $car, [
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays(4)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Tunis',
        ]);

        $this->expectException(BookingConflictException::class);

        $this->service->create(User::factory()->create(), $car, [
            'start_date' => $start->copy()->addDays(2)->toDateString(),
            'end_date' => $start->copy()->addDays(6)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Tunis',
        ]);
    }

    public function test_back_to_back_bookings_are_allowed(): void
    {
        $user = User::factory()->create();
        $car = $this->car(80);
        $start = now()->addDays(10);

        $this->service->create($user, $car, [
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays(2)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Tunis',
        ]);

        $second = $this->service->create($user, $car, [
            'start_date' => $start->copy()->addDays(3)->toDateString(),
            'end_date' => $start->copy()->addDays(5)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Tunis',
        ]);

        $this->assertTrue($second->exists);
        $this->assertSame(2, Booking::count());
    }

    public function test_cancellation_rules_depend_on_the_start_date(): void
    {
        $user = User::factory()->create();
        $car = $this->car();

        $early = Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => Carbon::now()->addDays(10)->toDateString(),
            'end_date' => Carbon::now()->addDays(12)->toDateString(),
            'status' => BookingStatus::Pending,
        ]);

        $late = Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => Carbon::now()->addDay()->toDateString(),
            'end_date' => Carbon::now()->addDays(3)->toDateString(),
            'status' => BookingStatus::Confirmed,
        ]);

        $this->assertTrue($early->isCancellable());
        $this->assertFalse($late->isCancellable());

        $this->service->cancel($early);
        $this->assertSame(BookingStatus::Cancelled, $early->fresh()->status);

        $this->expectException(InvalidArgumentException::class);
        $this->service->cancel($late);
    }
}
