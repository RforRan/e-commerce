<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\CartItem;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutsAndRoutesTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private Product $product;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);

        $this->admin = Admin::query()->create([
            'name' => 'Test Admin',
            'email' => 'admin@test.com',
            'password' => 'password123',
        ]);

        $menCategory = Category::query()->where('slug', 'men')->firstOrFail();
        $this->product = Product::query()->create([
            'category_id' => $menCategory->id,
            'name' => 'Sample Route Product',
            'slug' => 'sample-route-product',
            'regular_price' => 100000,
            'stock' => 5,
            'status' => 'published',
        ]);
    }

    public function test_landing_routes(): void
    {
        $publicRoutes = [
            '/' => 'landing.index',
            '/shop' => 'landing.shop',
            '/product' => 'landing.product',
            '/contact' => 'landing.contact',
            '/login' => 'landing.auth.login',
            '/register' => 'landing.auth.register',
        ];

        foreach ($publicRoutes as $uri => $view) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertViewIs($view);
        }

        $customer = User::factory()->create();
        CartItem::query()->create([
            'user_id' => $customer->id,
            'product_id' => $this->product->id,
            'quantity' => 1,
        ]);
        $this->actingAs($customer, 'web');

        $customerRoutes = [
            '/profile' => 'landing.profile',
            '/wishlist' => 'landing.wishlist',
            '/cart' => 'landing.cart',
            '/checkout' => 'landing.checkout',
            '/orders' => 'landing.orders.index',
        ];

        foreach ($customerRoutes as $uri => $view) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertViewIs($view);
        }
    }

    public function test_admin_routes(): void
    {
        $this->actingAs($this->admin, 'admin');

        $routes = [
            '/admin' => 'admin.dashboard',
            '/admin/product' => 'admin.product',
            '/admin/add-product' => 'admin.add-product',
            '/admin/order' => 'admin.order',
            '/admin/chart' => 'admin.chart',
            '/admin/data' => 'admin.data',
            '/admin/profile' => 'admin.profile',
        ];

        foreach ($routes as $uri => $view) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertViewIs($view);
        }
    }
}
