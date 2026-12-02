<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_when_accessing_profile(): void
    {
        $this->get(route('landing.profile'))->assertRedirect(route('landing.login'));
        $this->put(route('landing.profile.update'), [])->assertRedirect(route('landing.login'));
        $this->put(route('landing.profile.password'), [])->assertRedirect(route('landing.login'));
    }

    public function test_customer_can_update_profile_and_saved_address_autofills_checkout(): void
    {
        $this->seed(CategorySeeder::class);
        $menCategory = Category::query()->where('slug', 'men')->firstOrFail();

        $customer = User::factory()->create([
            'name' => 'Randi Lama',
            'email' => 'randi@example.com',
        ]);
        $otherCustomer = User::factory()->create([
            'email' => 'taken@example.com',
        ]);

        $this->actingAs($customer, 'web');

        // Rejects duplicate email from another customer
        $this->put(route('landing.profile.update'), [
            'name' => 'Randi Baru',
            'email' => 'taken@example.com',
        ])->assertSessionHasErrors('email');

        // Updates profile & default shipping address
        $this->put(route('landing.profile.update'), [
            'name' => 'Randi Baru',
            'email' => 'randi@example.com',
            'phone' => '+628123456789',
            'shipping_address' => 'Jl. Pandanaran No. 99',
            'city' => 'Semarang',
            'postal_code' => '50134',
        ])->assertRedirect(route('landing.profile'))
            ->assertSessionHas('success');

        $customer->refresh();
        $this->assertSame('Randi Baru', $customer->name);
        $this->assertSame('+628123456789', $customer->phone);
        $this->assertSame('Jl. Pandanaran No. 99', $customer->shipping_address);
        $this->assertSame('Semarang', $customer->city);
        $this->assertSame('50134', $customer->postal_code);

        // Verify checkout prefills saved phone & address
        $product = Product::query()->create([
            'category_id' => $menCategory->id,
            'name' => 'Kemeja Putih',
            'slug' => 'kemeja-putih',
            'regular_price' => 150000,
            'stock' => 5,
            'status' => 'published',
        ]);
        CartItem::query()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'quantity' => 1,
        ]);

        $this->get(route('landing.checkout'))
            ->assertStatus(200)
            ->assertSee('Randi Baru')
            ->assertSee('+628123456789')
            ->assertSee('Jl. Pandanaran No. 99')
            ->assertSee('Semarang')
            ->assertSee('50134');
    }

    public function test_customer_can_change_password_with_valid_current_password(): void
    {
        $customer = User::factory()->create([
            'password' => 'oldpassword123',
        ]);

        $this->actingAs($customer, 'web');

        // Wrong current password fails
        $this->put(route('landing.profile.password'), [
            'current_password' => 'wrongpassword',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertSessionHasErrors('current_password');

        // Correct current password updates password
        $this->put(route('landing.profile.password'), [
            'current_password' => 'oldpassword123',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ])->assertRedirect(route('landing.profile'))
            ->assertSessionHas('success');

        $customer->refresh();
        $this->assertTrue(Hash::check('newpassword123', $customer->password));
    }
}
