<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_profile_page_is_displayed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('profile.index'))
            ->assertOk()
            ->assertSee('Informations personnelles');
    }

    public function test_profile_information_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => 'Sophie Modifiée',
            'email' => 'sophie.new@example.com',
            'phone' => '+216 22 112 233',
            'address' => '10 rue de la Kasbah, Tunis',
            'governorate' => 'Tunis',
            'city' => 'Tunis',
            'postal_code' => '1001',
        ])->assertSessionHasNoErrors()
            ->assertRedirect(route('profile.index'));

        $user->refresh();

        $this->assertSame('Sophie Modifiée', $user->name);
        $this->assertSame('+216 22 112 233', $user->phone);
        $this->assertSame('10 rue de la Kasbah, Tunis', $user->address);
        $this->assertSame('Tunis', $user->governorate);
        $this->assertSame('1001', $user->postal_code);
    }

    public function test_email_must_be_unique(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $this->actingAs($user)->patch(route('profile.update'), [
            'name' => $user->name,
            'email' => $other->email,
        ])->assertSessionHasErrors('email');
    }

    public function test_password_can_be_updated(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('password.update'), [
            'current_password' => 'password',
            'password' => 'nouveau-mot-de-passe',
            'password_confirmation' => 'nouveau-mot-de-passe',
        ])->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('nouveau-mot-de-passe', $user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->put(route('password.update'), [
            'current_password' => 'mauvais-mot-de-passe',
            'password' => 'nouveau-mot-de-passe',
            'password_confirmation' => 'nouveau-mot-de-passe',
        ])->assertSessionHasErrorsIn('updatePassword', 'current_password');
    }

    public function test_account_can_be_deleted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->delete(route('profile.destroy'), ['password' => 'password'])
            ->assertRedirect('/');

        $this->assertGuest();
        $this->assertNull($user->fresh());
    }
}
