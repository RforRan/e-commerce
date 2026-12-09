<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthCustomerTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_register_and_is_automatically_logged_in(): void
    {
        $response = $this->post(route('landing.register.submit'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect(route('landing.index'));
        $this->assertDatabaseHas('users', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
        ]);
        $this->assertDatabaseMissing('admins', [
            'email' => 'budi@example.com',
        ]);
        $this->assertAuthenticated('web');
        $this->assertGuest('admin');
    }

    public function test_customer_register_validates_unique_email_and_password_confirmation(): void
    {
        User::factory()->create(['email' => 'existing@example.com']);

        $response = $this->post(route('landing.register.submit'), [
            'name' => 'Test',
            'email' => 'existing@example.com',
            'password' => 'short',
            'password_confirmation' => 'mismatch',
        ]);

        $response->assertSessionHasErrors(['email', 'password']);
        $this->assertGuest('web');
    }

    public function test_customer_can_login_and_logout_on_web_guard(): void
    {
        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $loginResponse = $this->post(route('landing.login.submit'), [
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect(route('landing.index'));
        $this->assertAuthenticatedAs($customer, 'web');

        $logoutResponse = $this->post(route('landing.logout'));
        $logoutResponse->assertRedirect(route('landing.index'));
        $this->assertGuest('web');
    }

    public function test_admin_credentials_cannot_login_through_customer_login(): void
    {
        Admin::query()->create([
            'name' => 'Admin Only',
            'email' => 'adminonly@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->post(route('landing.login.submit'), [
            'email' => 'adminonly@example.com',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('web');
    }
}
