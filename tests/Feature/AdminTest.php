<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Models\Booking;
use App\Models\Car;
use App\Models\Category;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
    }

    public function test_clients_cannot_access_the_admin_area(): void
    {
        $client = User::factory()->create();

        $this->actingAs($client)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($client)->get(route('admin.cars.index'))->assertForbidden();
        $this->actingAs($client)->get(route('admin.bookings.index'))->assertForbidden();
        $this->actingAs($client)->get(route('admin.payments.index'))->assertForbidden();
    }

    public function test_admin_can_open_every_admin_screen(): void
    {
        $admin = User::factory()->admin()->create();
        $car = Car::factory()->create();
        $booking = Booking::factory()->create(['car_id' => $car->id, 'user_id' => User::factory()->create()->id]);
        Payment::factory()->create(['booking_id' => $booking->id]);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cars.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cars.create'))->assertOk();
        $this->actingAs($admin)->get(route('admin.cars.show', $car))->assertOk();
        $this->actingAs($admin)->get(route('admin.cars.edit', $car))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.bookings.show', $booking))->assertOk();
        $this->actingAs($admin)->get(route('admin.users.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.payments.index'))->assertOk();
        $this->actingAs($admin)->get(route('admin.categories.index'))->assertOk();
    }

    public function test_admin_can_create_a_car(): void
    {
        $admin = User::factory()->admin()->create();
        $category = Category::factory()->create();

        $this->actingAs($admin)->post(route('admin.cars.store'), [
            'brand' => 'Tesla',
            'model' => 'Model 3',
            'year' => 2024,
            'category_id' => $category->id,
            'description' => 'Berline électrique autonome avec 500 km d\'autonomie.',
            'price_per_day' => 120,
            'transmission' => 'automatic',
            'fuel_type' => 'electric',
            'seats' => 5,
            'doors' => 4,
            'registration_number' => 'ZZ-999-ZZ',
            'status' => 'available',
        ])->assertRedirect(route('admin.cars.index'));

        $this->assertDatabaseHas('cars', [
            'brand' => 'Tesla',
            'model' => 'Model 3',
            'registration_number' => 'ZZ-999-ZZ',
        ]);
    }

    public function test_car_validation_rejects_duplicate_registration(): void
    {
        $admin = User::factory()->admin()->create();
        $existing = Car::factory()->create();

        $this->actingAs($admin)->post(route('admin.cars.store'), [
            'brand' => 'Audi',
            'model' => 'Q4',
            'year' => 2024,
            'category_id' => $existing->category_id,
            'description' => 'SUV électrique compact.',
            'price_per_day' => 100,
            'transmission' => 'automatic',
            'fuel_type' => 'electric',
            'seats' => 5,
            'doors' => 5,
            'registration_number' => $existing->registration_number,
            'status' => 'available',
        ])->assertSessionHasErrors('registration_number');
    }

    public function test_admin_can_update_a_car_price(): void
    {
        $admin = User::factory()->admin()->create();
        $car = Car::factory()->create(['price_per_day' => 50]);

        $this->actingAs($admin)->put(route('admin.cars.update', $car), [
            'brand' => $car->brand,
            'model' => $car->model,
            'year' => $car->year,
            'category_id' => $car->category_id,
            'description' => $car->description,
            'price_per_day' => 75.50,
            'transmission' => $car->getRawOriginal('transmission'),
            'fuel_type' => $car->getRawOriginal('fuel_type'),
            'seats' => $car->seats,
            'doors' => $car->doors,
            'registration_number' => $car->registration_number,
            'status' => 'available',
        ])->assertRedirect(route('admin.cars.index'));

        $this->assertEquals(75.50, (float) $car->fresh()->price_per_day);
    }

    public function test_a_car_with_bookings_can_be_deleted_without_deleting_booking_history(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create();
        $car = Car::factory()->create();
        $activeBooking = Booking::factory()->create([
            'car_id' => $car->id,
            'user_id' => $client->id,
            'status' => BookingStatus::Confirmed,
        ]);
        $completedBooking = Booking::factory()->completed()->create([
            'car_id' => $car->id,
            'user_id' => $client->id,
        ]);
        $payment = Payment::factory()->create(['booking_id' => $completedBooking->id]);

        $this->actingAs($admin)->delete(route('admin.cars.destroy', $car))
            ->assertRedirect(route('admin.cars.index'))
            ->assertSessionHas('success', "Le véhicule a été retiré du catalogue. L'historique des réservations est conservé.");

        $this->assertSoftDeleted($car);
        $this->assertModelExists($activeBooking);
        $this->assertModelExists($completedBooking);
        $this->assertModelExists($payment);
        $this->assertSame($car->id, $completedBooking->fresh()->car->id);

        $this->get(route('cars.index'))->assertOk()->assertDontSee($car->registration_number);
        $this->actingAs($client)->get(route('bookings.show', $completedBooking))
            ->assertOk()
            ->assertSee($car->full_name)
            ->assertSee('Véhicule retiré du catalogue');
    }

    public function test_an_image_can_be_deleted_from_a_car_with_active_bookings(): void
    {
        Storage::fake('public');

        $admin = User::factory()->admin()->create();
        $car = Car::factory()->create();
        $booking = Booking::factory()->create([
            'car_id' => $car->id,
            'user_id' => User::factory()->create()->id,
            'status' => BookingStatus::Confirmed,
        ]);
        $imagePath = 'cars/gallery-image.jpg';
        Storage::disk('public')->put($imagePath, 'image');
        $image = $car->images()->create(['image_path' => $imagePath]);

        $this->actingAs($admin)->get(route('admin.cars.edit', $car))
            ->assertOk()
            ->assertSee('form="delete-car-image-'.$image->id.'"', false)
            ->assertSeeInOrder(['</form>', '<form id="delete-car-image-'.$image->id.'"'], false);

        $this->actingAs($admin)->delete(route('admin.cars.images.destroy', [$car, $image]))
            ->assertRedirect()
            ->assertSessionHas('success');

        $this->assertModelMissing($image);
        $this->assertModelExists($car);
        $this->assertModelExists($booking);
        Storage::disk('public')->assertMissing($imagePath);
    }

    public function test_admin_can_confirm_a_pending_booking(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create([
            'user_id' => User::factory()->create()->id,
            'car_id' => Car::factory()->create()->id,
            'status' => BookingStatus::Pending,
        ]);

        $this->actingAs($admin)->post(route('admin.bookings.confirm', $booking))
            ->assertRedirect();

        $this->assertSame(BookingStatus::Confirmed, $booking->fresh()->status);
    }

    public function test_admin_can_record_a_payment(): void
    {
        $admin = User::factory()->admin()->create();
        $booking = Booking::factory()->create([
            'user_id' => User::factory()->create()->id,
            'car_id' => Car::factory()->create()->id,
            'total_price' => 420,
        ]);

        $this->actingAs($admin)->post(route('admin.payments.store'), [
            'booking_id' => $booking->id,
            'amount' => 420,
            'payment_method' => 'bank_transfer',
            'status' => 'paid',
            'transaction_reference' => 'TX-TEST-0001',
        ])->assertRedirect(route('admin.payments.index'));

        $this->assertDatabaseHas('payments', [
            'booking_id' => $booking->id,
            'amount' => 420,
            'status' => 'paid',
            'transaction_reference' => 'TX-TEST-0001',
        ]);
    }

    public function test_admin_can_disable_a_client_account_and_that_client_can_no_longer_log_in(): void
    {
        $admin = User::factory()->admin()->create();
        $client = User::factory()->create();

        $this->actingAs($admin)->post(route('admin.users.toggle', $client));
        $this->assertSame('inactive', $client->fresh()->status->value);

        $this->post(route('logout'));
        $this->post(route('login'), ['email' => $client->email, 'password' => 'password'])
            ->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_admin_can_manage_categories(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->post(route('admin.categories.store'), ['name' => 'Cabriolet'])
            ->assertRedirect();

        $category = Category::where('name', 'Cabriolet')->firstOrFail();
        $this->assertSame('cabriolet', $category->slug);

        $this->actingAs($admin)->put(route('admin.categories.update', $category), [
            'name' => 'Cabriolet premium',
        ])->assertRedirect();

        $this->assertSame('Cabriolet premium', $category->fresh()->name);
    }
}
