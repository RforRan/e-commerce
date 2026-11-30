<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayoutsAndRoutesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);

        $menCategory = Category::query()->where('slug', 'men')->firstOrFail();
        Product::query()->create([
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
        $routes = [
            '/' => 'landing.index',
            '/shop' => 'landing.shop',
            '/product' => 'landing.product',
            '/cart' => 'landing.cart',
            '/checkout' => 'landing.checkout',
            '/contact' => 'landing.contact',
        ];

        foreach ($routes as $uri => $view) {
            $response = $this->get($uri);
            $response->assertStatus(200);
            $response->assertViewIs($view);
        }
    }

    public function test_admin_routes(): void
    {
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
