<?php

namespace Tests\Feature;

use App\Models\CartItem;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Wishlist;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerShoppingFlowTest extends TestCase
{
    use RefreshDatabase;

    private Category $menCategory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);
        $this->menCategory = Category::query()->where('slug', 'men')->firstOrFail();
    }

    public function test_guest_is_redirected_to_customer_login_for_wishlist_cart_and_checkout(): void
    {
        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Polo Classic',
            'slug' => 'polo-classic',
            'regular_price' => 150000,
            'stock' => 10,
            'status' => 'published',
        ]);

        $this->get(route('landing.wishlist'))->assertRedirect(route('landing.login'));
        $this->post(route('landing.wishlist.toggle', $product))->assertRedirect(route('landing.login'));
        $this->get(route('landing.cart'))->assertRedirect(route('landing.login'));
        $this->post(route('landing.cart.store'), ['product_id' => $product->id])->assertRedirect(route('landing.login'));
        $this->get(route('landing.checkout'))->assertRedirect(route('landing.login'));
    }

    public function test_customer_can_toggle_and_remove_wishlist_items(): void
    {
        $customer = User::factory()->create();
        $otherCustomer = User::factory()->create();

        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Kemeja Oxford',
            'slug' => 'kemeja-oxford',
            'regular_price' => 250000,
            'stock' => 5,
            'status' => 'published',
        ]);

        $this->actingAs($customer, 'web');

        // Add to wishlist
        $this->post(route('landing.wishlist.toggle', $product))->assertRedirect();
        $this->assertDatabaseHas('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        $this->get(route('landing.wishlist'))
            ->assertStatus(200)
            ->assertSee('Kemeja Oxford')
            ->assertSee('Rp 250.000');

        // Toggle again removes from wishlist
        $this->post(route('landing.wishlist.toggle', $product))->assertRedirect();
        $this->assertDatabaseMissing('wishlists', [
            'user_id' => $customer->id,
            'product_id' => $product->id,
        ]);

        // Authorization check on destroy
        $otherWishlist = Wishlist::query()->create([
            'user_id' => $otherCustomer->id,
            'product_id' => $product->id,
        ]);
        $this->delete(route('landing.wishlist.destroy', $otherWishlist))->assertStatus(403);
    }

    public function test_customer_can_add_update_and_remove_cart_items_with_stock_validation(): void
    {
        $customer = User::factory()->create();
        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Jaket Harrington',
            'slug' => 'jaket-harrington',
            'regular_price' => 300000,
            'stock' => 6,
            'status' => 'published',
        ]);
        $product->variants()->create(['size' => 'M', 'stock' => 4]);
        $product->variants()->create(['size' => 'L', 'stock' => 2]);

        $this->actingAs($customer, 'web');

        // Add 2 of size M
        $this->post(route('landing.cart.store'), [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 2,
        ])->assertRedirect();

        // Adding 1 more increments existing item to 3
        $this->post(route('landing.cart.store'), [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 1,
        ])->assertRedirect();

        $cartItem = CartItem::query()->where('user_id', $customer->id)->firstOrFail();
        $this->assertSame(3, $cartItem->quantity);
        $this->assertSame('M', $cartItem->size);

        // Exceeding variant stock (4) is rejected
        $this->post(route('landing.cart.store'), [
            'product_id' => $product->id,
            'size' => 'M',
            'quantity' => 2,
        ])->assertSessionHas('error');

        $cartItem->refresh();
        $this->assertSame(3, $cartItem->quantity);

        // Cart page shows formatted Rupiah subtotal (3 x 300.000 = 900.000)
        $this->get(route('landing.cart'))
            ->assertStatus(200)
            ->assertSee('Jaket Harrington')
            ->assertSee('Rp 900.000');

        // Update cart quantity to 4
        $this->patch(route('landing.cart.update'), [
            'quantities' => [$cartItem->id => 4],
        ])->assertRedirect(route('landing.cart'));

        $cartItem->refresh();
        $this->assertSame(4, $cartItem->quantity);

        // Delete item
        $this->delete(route('landing.cart.destroy', $cartItem))->assertRedirect();
        $this->assertDatabaseMissing('cart_items', ['id' => $cartItem->id]);
    }

    public function test_customer_checkout_creates_pending_order_decrements_stock_and_clears_cart(): void
    {
        $customer = User::factory()->create([
            'name' => 'Randi Pratama',
            'email' => 'randi@example.com',
        ]);
        $otherCustomer = User::factory()->create();

        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Celana Chino',
            'slug' => 'celana-chino',
            'regular_price' => 220000,
            'stock' => 10,
            'status' => 'published',
        ]);
        $variantL = $product->variants()->create(['size' => 'L', 'stock' => 5]);

        $this->actingAs($customer, 'web');

        // Empty cart redirects from checkout back to cart
        $this->get(route('landing.checkout'))->assertRedirect(route('landing.cart'));

        // Add 2 items to cart
        CartItem::query()->create([
            'user_id' => $customer->id,
            'product_id' => $product->id,
            'size' => 'L',
            'quantity' => 2,
        ]);

        $this->get(route('landing.checkout'))
            ->assertStatus(200)
            ->assertSee('Celana Chino')
            ->assertSee('Rp 440.000');

        // Place order
        $orderResponse = $this->post(route('landing.checkout.store'), [
            'recipient_name' => 'Randi Pratama',
            'recipient_email' => 'randi@example.com',
            'recipient_phone' => '+628123456789',
            'shipping_address' => 'Jl. Pandanaran No. 10',
            'city' => 'Semarang',
            'postal_code' => '50134',
            'notes' => 'Titip satpam',
        ]);

        $order = Order::query()->with('items')->firstOrFail();
        $orderResponse->assertRedirect(route('landing.orders.show', $order));

        $this->assertSame('pending', $order->status);
        $this->assertSame('440000.00', $order->total_amount);
        $this->assertCount(1, $order->items);
        $this->assertSame('Celana Chino', $order->items->first()->product_name);
        $this->assertSame('L', $order->items->first()->size);
        $this->assertSame(2, $order->items->first()->quantity);

        // Stock decremented on both product and variant
        $product->refresh();
        $variantL->refresh();
        $this->assertSame(8, $product->stock);
        $this->assertSame(3, $variantL->stock);

        // Cart cleared
        $this->assertDatabaseCount('cart_items', 0);

        // Order confirmation page & list accessible by owner
        $this->get(route('landing.orders.show', $order))
            ->assertStatus(200)
            ->assertSee($order->order_number)
            ->assertSee('Rp 440.000');

        $this->get(route('landing.orders.index'))
            ->assertStatus(200)
            ->assertSee($order->order_number);

        // Other customer cannot view this order
        $this->actingAs($otherCustomer, 'web');
        $this->get(route('landing.orders.show', $order))->assertStatus(403);
    }
}
