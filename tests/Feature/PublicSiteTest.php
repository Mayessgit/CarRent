<?php

namespace Tests\Feature;

use App\Models\Car;
use App\Models\Category;
use App\Models\Review;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_page_is_rendered_with_the_slogan(): void
    {
        Car::factory()->count(3)->create(['status' => 'available']);

        $this->get('/')
            ->assertOk()
            ->assertSee('Votre liberté')
            ->assertSee('Les voitures les plus populaires')
            ->assertSee('TND')
            ->assertSee('Tunisie');
    }

    public function test_catalogue_lists_available_cars(): void
    {
        $car = Car::factory()->create([
            'brand' => 'Renault',
            'model' => 'Clio',
            'status' => 'available',
        ]);

        $this->get(route('cars.index'))
            ->assertOk()
            ->assertSee('Renault')
            ->assertSee($car->registration_number);
    }

    public function test_catalogue_filters_by_category_and_price(): void
    {
        $cheap = Category::factory()->create(['name' => 'Économique']);
        $luxury = Category::factory()->create(['name' => 'Luxe']);

        $cheapCar = Car::factory()->create([
            'brand' => 'Dacia',
            'model' => 'Sandero',
            'category_id' => $cheap->id,
            'price_per_day' => 35,
        ]);

        Car::factory()->create([
            'brand' => 'Mercedes',
            'model' => 'GLE',
            'category_id' => $luxury->id,
            'price_per_day' => 250,
        ]);

        $response = $this->get(route('cars.index', [
            'category_id' => $cheap->id,
            'max_price' => 50,
        ]));

        $response->assertOk()->assertSee('Sandero')->assertDontSee('GLE');
    }

    public function test_ajax_search_returns_a_json_payload(): void
    {
        Car::factory()->create(['brand' => 'Peugeot', 'model' => '3008']);

        $this->getJson(route('cars.index', ['search' => 'Peugeot', 'ajax' => 1]))
            ->assertOk()
            ->assertJsonStructure(['html', 'count', 'pagination'])
            ->assertJsonPath('count', 1);
    }

    public function test_car_detail_page_shows_specs_and_reviews(): void
    {
        $car = Car::factory()->create(['brand' => 'BMW', 'model' => 'Série 3']);
        $user = User::factory()->create();

        Review::create([
            'user_id' => $user->id,
            'car_id' => $car->id,
            'booking_id' => \App\Models\Booking::factory()->create([
                'user_id' => $user->id,
                'car_id' => $car->id,
            ])->id,
            'rating' => 5,
            'comment' => 'Voiture parfaite pour un long trajet.',
        ]);

        $this->get(route('cars.show', $car))
            ->assertOk()
            ->assertSee('Caractéristiques techniques')
            ->assertSee('Voiture parfaite pour un long trajet.');
    }

    public function test_login_screen_is_rendered(): void
    {
        $this->get(route('login'))->assertOk()->assertSee('Bon retour');
    }

    public function test_client_can_register_with_phone_number(): void
    {
        $response = $this->post(route('register'), [
            'name' => 'Nadia El Fassi',
            'email' => 'nadia@example.com',
            'phone' => '+216 55 443 322',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticated();

        $this->assertDatabaseHas('users', [
            'email' => 'nadia@example.com',
            'role' => 'client',
            'status' => 'active',
        ]);
    }

    public function test_active_client_can_log_in_and_reaches_their_space(): void
    {
        $user = User::factory()->create();

        $this->post(route('login'), [
            'email' => $user->email,
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
        $this->get(route('dashboard'))->assertRedirect(route('bookings.index'));
    }

    public function test_admin_is_redirected_to_the_admin_dashboard_after_login(): void
    {
        $admin = User::factory()->admin()->create();

        $this->post(route('login'), [
            'email' => $admin->email,
            'password' => 'password',
        ]);

        $this->get(route('dashboard'))->assertRedirect(route('admin.dashboard'));
    }
}
