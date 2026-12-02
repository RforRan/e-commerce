<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthAdminTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_admin_login_when_accessing_admin_panel(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.product'))->assertRedirect(route('admin.login'));
    }

    public function test_customer_logged_in_on_web_guard_cannot_access_admin_panel(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer, 'web');

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
    }

    public function test_customer_credentials_cannot_login_at_admin_login(): void
    {
        User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $response = $this->post(route('admin.login.submit'), [
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    public function test_admin_seeder_and_login_logout_work_independently_from_customer_guard(): void
    {
        $this->seed(AdminSeeder::class);

        $customer = User::factory()->create([
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ]);

        $this->post(route('landing.login.submit'), [
            'email' => 'customer@example.com',
            'password' => 'secret123',
        ])->assertRedirect(route('landing.index'));

        $this->post(route('admin.login.submit'), [
            'email' => 'admin@ecommerce.com',
            'password' => 'password123',
        ])->assertRedirect(route('admin.dashboard'));

        $admin = Admin::query()->where('email', 'admin@ecommerce.com')->firstOrFail();
        $this->assertAuthenticatedAs($customer, 'web');
        $this->assertAuthenticatedAs($admin, 'admin');

        $this->get(route('admin.dashboard'))
            ->assertStatus(200)
            ->assertSee('Admin FashStore');

        // Logging out admin keeps customer session intact
        $this->post(route('admin.logout'))->assertRedirect(route('admin.login'));
        $this->assertGuest('admin');
        $this->assertAuthenticatedAs($customer, 'web');

        // Logging out customer clears web guard
        $this->post(route('landing.logout'))->assertRedirect(route('landing.index'));
        $this->assertGuest('web');
    }
}
