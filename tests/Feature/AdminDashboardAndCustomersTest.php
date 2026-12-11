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

class AdminDashboardAndCustomersTest extends TestCase
{
    use RefreshDatabase;

    private Admin $admin;

    private User $customerOne;

    private User $customerTwo;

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

        $this->customerOne = User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'phone' => '+62811111111',
            'city' => 'Semarang',
            'shipping_address' => 'Jl. Pemuda No. 1',
            'postal_code' => '50132',
        ]);

        $this->customerTwo = User::factory()->create([
            'name' => 'Siti Lestari',
            'email' => 'siti@example.com',
            'city' => 'Surabaya',
        ]);

        $this->menCategory = Category::query()->where('slug', 'men')->firstOrFail();
    }

    public function test_non_admin_cannot_access_dashboard_customers_or_reports(): void
    {
        $this->actingAs($this->customerOne, 'web');

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.customers'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.customers.show', $this->customerOne))->assertRedirect(route('admin.login'));
        $this->get(route('admin.chart'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.data'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.data.export'))->assertRedirect(route('admin.login'));
    }

    public function test_dashboard_and_navigation_show_live_metrics_without_dead_template_links(): void
    {
        $lowStockProduct = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Jaket Kulit Premium',
            'slug' => 'jaket-kulit-premium',
            'regular_price' => 400000,
            'stock' => 2,
            'status' => 'published',
        ]);

        $paidOrder = Order::query()->create([
            'user_id' => $this->customerOne->id,
            'order_number' => 'ORD-20261211-PAID01',
            'recipient_name' => 'Budi Santoso',
            'recipient_email' => 'budi@example.com',
            'recipient_phone' => '+62811111111',
            'shipping_address' => 'Jl. Pemuda No. 1',
            'city' => 'Semarang',
            'total_amount' => 400000,
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'qris',
            'paid_at' => now(),
        ]);
        $paidOrder->items()->create([
            'product_id' => $lowStockProduct->id,
            'product_name' => $lowStockProduct->name,
            'size' => 'L',
            'unit_price' => 400000,
            'quantity' => 1,
            'subtotal' => 400000,
        ]);

        Order::query()->create([
            'user_id' => $this->customerTwo->id,
            'order_number' => 'ORD-20261211-PEND01',
            'recipient_name' => 'Siti Lestari',
            'recipient_email' => 'siti@example.com',
            'recipient_phone' => '+62822222222',
            'shipping_address' => 'Jl. Tunjungan No. 5',
            'city' => 'Surabaya',
            'total_amount' => 150000,
            'status' => 'pending',
            'payment_status' => 'unpaid',
        ]);

        $this->actingAs($this->admin, 'admin');

        $response = $this->get(route('admin.dashboard'));
        $response->assertStatus(200)
            ->assertSee('Rp 400.000')
            ->assertSee('Jaket Kulit Premium')
            ->assertSee('ORD-20261211-PAID01')
            ->assertSee('1 Pending')
            ->assertDontSee('ecommerce-customers.html')
            ->assertDontSee('app-emailbox.html')
            ->assertDontSee('Andrew Carry');
    }

    public function test_admin_can_list_search_and_view_customer_details(): void
    {
        Order::query()->create([
            'user_id' => $this->customerOne->id,
            'order_number' => 'ORD-20261211-CUST01',
            'recipient_name' => 'Budi Santoso',
            'recipient_email' => 'budi@example.com',
            'recipient_phone' => '+62811111111',
            'shipping_address' => 'Jl. Pemuda No. 1',
            'city' => 'Semarang',
            'total_amount' => 275000,
            'status' => 'completed',
            'payment_status' => 'paid',
        ]);

        Order::query()->create([
            'user_id' => $this->customerOne->id,
            'order_number' => 'ORD-20261211-CANC01',
            'recipient_name' => 'Budi Santoso',
            'recipient_email' => 'budi@example.com',
            'recipient_phone' => '+62811111111',
            'shipping_address' => 'Jl. Pemuda No. 1',
            'city' => 'Semarang',
            'total_amount' => 999000,
            'status' => 'cancelled',
            'payment_status' => 'cancelled',
        ]);

        $this->actingAs($this->admin, 'admin');

        $this->get(route('admin.customers', ['search' => 'Semarang']))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee('Rp 275.000')
            ->assertDontSee('Siti Lestari');

        $this->get(route('admin.customers.show', $this->customerOne))
            ->assertStatus(200)
            ->assertSee('Budi Santoso')
            ->assertSee('Jl. Pemuda No. 1')
            ->assertSee('Rp 275.000')
            ->assertSee('ORD-20261211-CUST01');
    }

    public function test_admin_analytics_chart_and_sales_report_csv_export(): void
    {
        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Kaos Polos Premium',
            'slug' => 'kaos-polos-premium',
            'regular_price' => 125000,
            'stock' => 20,
            'status' => 'published',
        ]);

        $order = Order::query()->create([
            'user_id' => $this->customerOne->id,
            'order_number' => 'ORD-20261211-REP001',
            'recipient_name' => 'Budi Santoso',
            'recipient_email' => 'budi@example.com',
            'recipient_phone' => '+62811111111',
            'shipping_address' => 'Jl. Pemuda No. 1',
            'city' => 'Semarang',
            'total_amount' => 250000,
            'status' => 'processing',
            'payment_status' => 'paid',
            'payment_method' => 'dana',
            'paid_at' => now(),
        ]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'M',
            'unit_price' => 125000,
            'quantity' => 2,
            'subtotal' => 250000,
        ]);

        $this->actingAs($this->admin, 'admin');

        $this->get(route('admin.chart'))
            ->assertStatus(200)
            ->assertSee('Rp 250.000')
            ->assertSee('Kaos Polos Premium');

        $this->get(route('admin.data', ['status' => 'processing']))
            ->assertStatus(200)
            ->assertSee('ORD-20261211-REP001')
            ->assertSee('Rp 250.000')
            ->assertDontSee('Tiger Nixon');

        $export = $this->get(route('admin.data.export', ['status' => 'processing']));
        $export->assertStatus(200);
        $this->assertStringContainsString('text/csv', (string) $export->headers->get('Content-Type'));
        $csvContent = $export->streamedContent();
        $this->assertStringContainsString('ORD-20261211-REP001', $csvContent);
        $this->assertStringContainsString('Budi Santoso', $csvContent);
    }
}
