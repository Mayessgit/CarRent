<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function availableCar(float $price = 100): Car
    {
        return Car::factory()->create(['price_per_day' => $price, 'status' => 'available']);
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('bookings.index'))->assertRedirect(route('login'));
        $this->post(route('bookings.store'), [])->assertRedirect(route('login'));
    }

    public function test_client_can_see_the_reservation_form(): void
    {
        $user = User::factory()->create();
        $car = $this->availableCar();

        $this->actingAs($user)
            ->get(route('bookings.create', ['car_id' => $car->id]))
            ->assertOk()
            ->assertSee($car->model)
            ->assertSee('Confirmer la réservation');
    }

    public function test_client_can_create_a_booking_and_server_recalculates_the_price(): void
    {
        $user = User::factory()->create();
        $car = $this->availableCar(100);

        $response = $this->actingAs($user)->post(route('bookings.store'), [
            'car_id' => $car->id,
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Sfax',
            'notes' => 'Siège bébé',
            'options' => ['insurance' => 1],
            'terms' => 1,
            'total_price' => 9999,
            'price_per_day' => 1,
        ]);

        $booking = Booking::firstOrFail();

        $response->assertRedirect(route('bookings.show', $booking));
        $this->assertSame($user->id, $booking->user_id);
        $this->assertSame(3, $booking->number_of_days);
        $this->assertEquals(300.0, (float) $booking->total_price - (float) $booking->options_price);
        $this->assertEquals(75.0, (float) $booking->options_price); // assurance 25 TND x 3 jours
        $this->assertSame(BookingStatus::Pending, $booking->status);
    }

    public function test_terms_must_be_accepted(): void
    {
        $user = User::factory()->create();
        $car = $this->availableCar();

        $this->actingAs($user)->post(route('bookings.store'), [
            'car_id' => $car->id,
            'start_date' => now()->addDays(3)->toDateString(),
            'end_date' => now()->addDays(5)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Sfax',
        ])->assertSessionHasErrors('terms');

        $this->assertSame(0, Booking::count());
    }

    public function test_a_vehicle_cannot_be_double_booked_on_the_same_period(): void
    {
        $user = User::factory()->create();
        $car = $this->availableCar();

        $start = now()->addDays(5);

        Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'start_date' => $start->toDateString(),
            'end_date' => $start->copy()->addDays(4)->toDateString(),
            'status' => BookingStatus::Confirmed,
        ]);

        $this->actingAs(User::factory()->create())->post(route('bookings.store'), [
            'car_id' => $car->id,
            'start_date' => $start->copy()->addDay()->toDateString(),
            'end_date' => $start->copy()->addDays(3)->toDateString(),
            'pickup_location' => 'Centre-ville de Tunis',
            'return_location' => 'Centre-ville de Tunis',
            'terms' => 1,
        ])->assertSessionHasErrors('end_date');

        $this->assertSame(1, Booking::count());
    }

    public function test_a_client_cannot_view_someone_elses_booking(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $booking = Booking::factory()->create([
            'user_id' => $owner->id,
            'car_id' => $this->availableCar()->id,
        ]);

        $this->actingAs($other)->get(route('bookings.show', $booking))->assertForbidden();
        $this->actingAs($owner)->get(route('bookings.show', $booking))->assertOk();
    }

    public function test_client_can_cancel_a_future_booking(): void
    {
        $user = User::factory()->create();

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $this->availableCar()->id,
            'start_date' => now()->addDays(10)->toDateString(),
            'end_date' => now()->addDays(12)->toDateString(),
            'status' => BookingStatus::Confirmed,
        ]);

        $this->actingAs($user)
            ->post(route('bookings.cancel', $booking), ['reason' => 'Changement de programme'])
            ->assertRedirect(route('bookings.show', $booking));

        $this->assertSame(BookingStatus::Cancelled, $booking->fresh()->status);
    }

    public function test_client_cannot_cancel_a_booking_starting_tomorrow(): void
    {
        $user = User::factory()->create();

        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $this->availableCar()->id,
            'start_date' => now()->addDay()->toDateString(),
            'end_date' => now()->addDays(3)->toDateString(),
            'status' => BookingStatus::Confirmed,
        ]);

        $this->actingAs($user)->post(route('bookings.cancel', $booking))->assertForbidden();
        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);
    }

    public function test_client_can_download_their_confirmation_pdf(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->create([
            'user_id' => $user->id,
            'car_id' => $this->availableCar()->id,
        ]);

        $response = $this->actingAs($user)->get(route('bookings.confirmation', $booking));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('content-type'));
    }

    public function test_disabled_accounts_are_logged_out(): void
    {
        $user = User::factory()->inactive()->create();

        $this->actingAs($user)->get(route('bookings.index'))->assertRedirect(route('login'));
        $this->assertGuest();
    }
}
