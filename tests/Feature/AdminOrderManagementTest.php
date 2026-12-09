<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminOrderManagementTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private User $customer;

    private Category $menCategory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);

        $this->admin = Admin::query()->create([
            'name' => 'Admin FashStore',
            'email' => 'admin@ecommerce.com',
            'password' => 'password123',
        ]);

        $this->customer = User::factory()->create([
            'name' => 'Budi Customer',
            'email' => 'budi@example.com',
        ]);

        $this->menCategory = Category::query()->where('slug', 'men')->firstOrFail();
    }

    public function test_non_admin_cannot_access_admin_order_endpoints(): void
    {
        $order = Order::query()->create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-20261202-AAAAAA',
            'recipient_name' => 'Budi',
            'recipient_email' => 'budi@example.com',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Merdeka 1',
            'city' => 'Semarang',
            'total_amount' => 150000,
            'status' => 'pending',
        ]);

        $this->actingAs($this->customer, 'web');

        $this->get(route('admin.order'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.order.show', $order))->assertRedirect(route('admin.login'));
        $this->patch(route('admin.order.update-status', $order), ['status' => 'processing'])
            ->assertRedirect(route('admin.login'));
    }

    public function test_admin_can_list_filter_search_and_view_order_detail(): void
    {
        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Kemeja Flanel',
            'slug' => 'kemeja-flanel',
            'regular_price' => 180000,
            'stock' => 10,
            'brand' => 'FashiWear',
            'status' => 'published',
        ]);

        $pendingOrder = Order::query()->create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-20261202-111111',
            'recipient_name' => 'Siti Aminah',
            'recipient_email' => 'siti@example.com',
            'recipient_phone' => '081111111',
            'shipping_address' => 'Jl. Pemuda 5',
            'city' => 'Semarang',
            'total_amount' => 360000,
            'status' => 'pending',
        ]);
        $pendingOrder->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'M',
            'unit_price' => 180000,
            'quantity' => 2,
            'subtotal' => 360000,
        ]);

        Order::query()->create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-20261202-222222',
            'recipient_name' => 'Andi Wijaya',
            'recipient_email' => 'andi@example.com',
            'recipient_phone' => '082222222',
            'shipping_address' => 'Jl. Sudirman 12',
            'city' => 'Jakarta',
            'total_amount' => 180000,
            'status' => 'completed',
        ]);

        $this->actingAs($this->admin, 'admin');

        // Full list
        $this->get(route('admin.order'))
            ->assertStatus(200)
            ->assertSee('ORD-20261202-111111')
            ->assertSee('Rp 360.000')
            ->assertSee('ORD-20261202-222222');

        // Filter by status & search
        $this->get(route('admin.order', ['status' => 'pending', 'search' => 'Siti']))
            ->assertStatus(200)
            ->assertSee('ORD-20261202-111111')
            ->assertDontSee('ORD-20261202-222222');

        // Detail page
        $this->get(route('admin.order.show', $pendingOrder))
            ->assertStatus(200)
            ->assertSee('ORD-20261202-111111')
            ->assertSee('Kemeja Flanel')
            ->assertSee('Jl. Pemuda 5')
            ->assertSee('Rp 360.000');
    }

    public function test_admin_can_manually_update_order_status_and_cancellation_restores_stock(): void
    {
        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Hoodie Oversize',
            'slug' => 'hoodie-oversize',
            'regular_price' => 250000,
            'stock' => 7, // after 3 ordered from initial 10
            'status' => 'published',
        ]);
        $variantL = $product->variants()->create(['size' => 'L', 'stock' => 2]); // after 3 ordered from initial 5

        $order = Order::query()->create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-20261202-333333',
            'recipient_name' => 'Randi',
            'recipient_email' => 'randi@example.com',
            'recipient_phone' => '08123456789',
            'shipping_address' => 'Jl. Pandanaran 10',
            'city' => 'Semarang',
            'total_amount' => 750000,
            'status' => 'pending',
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'L',
            'unit_price' => 250000,
            'quantity' => 3,
            'subtotal' => 750000,
        ]);

        $this->actingAs($this->admin, 'admin');

        // Invalid status fails validation
        $this->patch(route('admin.order.update-status', $order), ['status' => 'unknown'])
            ->assertSessionHasErrors('status');

        // Move through manual statuses without altering stock
        $this->patch(route('admin.order.update-status', $order), ['status' => 'processing'])
            ->assertSessionHas('success');
        $this->assertSame('processing', $order->fresh()->status);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(2, $variantL->fresh()->stock);

        $this->patch(route('admin.order.update-status', $order), ['status' => 'shipped'])
            ->assertSessionHas('success');
        $this->assertSame('shipped', $order->fresh()->status);

        // Cancel order -> restores stock
        $this->patch(route('admin.order.update-status', $order), ['status' => 'cancelled'])
            ->assertSessionHas('success');
        $this->assertSame('cancelled', $order->fresh()->status);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(5, $variantL->fresh()->stock);

        // Cancelling an already cancelled order does NOT double restore stock
        $this->patch(route('admin.order.update-status', $order), ['status' => 'cancelled']);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(5, $variantL->fresh()->stock);

        // Reactivating from cancelled -> deducts stock again
        $this->patch(route('admin.order.update-status', $order), ['status' => 'completed'])
            ->assertSessionHas('success');
        $this->assertSame('completed', $order->fresh()->status);
        $this->assertSame(7, $product->fresh()->stock);
        $this->assertSame(2, $variantL->fresh()->stock);
    }
}
