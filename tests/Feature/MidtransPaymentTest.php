<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\CategorySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MidtransPaymentTest extends TestCase
{
    use RefreshDatabase;

    private User $customer;

    private Category $menCategory;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CategorySeeder::class);

        config()->set('services.midtrans.server_key', 'SB-Mid-server-TESTKEY123');
        config()->set('services.midtrans.client_key', 'SB-Mid-client-TESTKEY123');
        config()->set('services.midtrans.is_production', false);

        $this->customer = User::factory()->create([
            'name' => 'Randi Customer',
            'email' => 'randi@example.com',
        ]);
        $this->menCategory = Category::query()->where('slug', 'men')->firstOrFail();
    }

    private function createOrderWithStock(int $qty = 2, string $paymentStatus = 'unpaid'): array
    {
        $product = Product::query()->create([
            'category_id' => $this->menCategory->id,
            'name' => 'Jaket Denim',
            'slug' => 'jaket-denim-' . uniqid(),
            'regular_price' => 200000,
            'stock' => 10 - $qty,
            'status' => 'published',
        ]);
        $variant = $product->variants()->create([
            'size' => 'L',
            'stock' => 5 - $qty,
        ]);

        $order = Order::query()->create([
            'user_id' => $this->customer->id,
            'order_number' => 'ORD-20261211-' . strtoupper(substr(uniqid(), -6)),
            'recipient_name' => 'Randi Customer',
            'recipient_email' => 'randi@example.com',
            'recipient_phone' => '+628123456789',
            'shipping_address' => 'Jl. Pandanaran No. 10',
            'city' => 'Semarang',
            'postal_code' => '50134',
            'total_amount' => 200000 * $qty,
            'status' => 'pending',
            'payment_status' => $paymentStatus,
        ]);

        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'size' => 'L',
            'unit_price' => 200000,
            'quantity' => $qty,
            'subtotal' => 200000 * $qty,
        ]);

        return [$order, $product, $variant];
    }

    private function makeSignature(string $orderId, string $statusCode, string $grossAmount): string
    {
        return hash('sha512', $orderId . $statusCode . $grossAmount . 'SB-Mid-server-TESTKEY123');
    }

    public function test_customer_can_create_and_reuse_snap_token_and_other_customer_is_forbidden(): void
    {
        Http::fake([
            'https://app.sandbox.midtrans.com/snap/v1/transactions' => Http::response([
                'token' => 'snap-token-123',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
            ], 201),
        ]);

        [$order] = $this->createOrderWithStock();
        $otherCustomer = User::factory()->create();

        $this->actingAs($otherCustomer, 'web');
        $this->postJson(route('landing.orders.pay', $order))->assertStatus(403);

        $this->actingAs($this->customer, 'web');
        $response = $this->postJson(route('landing.orders.pay', $order));

        $response->assertStatus(200)->assertJson([
            'snap_token' => 'snap-token-123',
            'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-123',
        ]);

        $order->refresh();
        $this->assertSame('midtrans', $order->payment_gateway);
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame($order->order_number, $order->payment_reference);
        $this->assertSame('snap-token-123', $order->payment_token);

        // Calling again while pending reuses existing token without making a second HTTP request
        $this->postJson(route('landing.orders.pay', $order))
            ->assertStatus(200)
            ->assertJson(['snap_token' => 'snap-token-123']);

        Http::assertSentCount(1);
    }

    public function test_webhook_rejects_invalid_signature_and_mismatched_gross_amount(): void
    {
        [$order] = $this->createOrderWithStock(2, 'pending');
        $order->update(['payment_reference' => $order->order_number]);

        $this->postJson(route('webhooks.midtrans'), [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '400000.00',
            'transaction_status' => 'settlement',
            'signature_key' => 'invalid-signature',
        ])->assertStatus(403);

        $wrongAmountPayload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '1000.00',
            'transaction_status' => 'settlement',
            'signature_key' => $this->makeSignature($order->order_number, '200', '1000.00'),
        ];

        $this->postJson(route('webhooks.midtrans'), $wrongAmountPayload)->assertStatus(422);

        $order->refresh();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('pending', $order->status);
    }

    public function test_webhook_settlement_marks_order_paid_and_processing_idempotently(): void
    {
        [$order] = $this->createOrderWithStock(2, 'pending');
        $order->update(['payment_reference' => $order->order_number]);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '200',
            'gross_amount' => '400000.00',
            'transaction_status' => 'settlement',
            'payment_type' => 'qris',
            'signature_key' => $this->makeSignature($order->order_number, '200', '400000.00'),
        ];

        $this->postJson(route('webhooks.midtrans'), $payload)->assertStatus(200);

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('qris', $order->payment_method);
        $this->assertNotNull($order->paid_at);
        $this->assertSame('processing', $order->status);

        // Duplicate notification stays idempotent
        $this->postJson(route('webhooks.midtrans'), $payload)->assertStatus(200);
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_webhook_expire_cancels_order_and_restores_stock_once(): void
    {
        [$order, $product, $variant] = $this->createOrderWithStock(3, 'pending');
        $order->update(['payment_reference' => $order->order_number]);

        $this->assertSame(7, $product->stock);
        $this->assertSame(2, $variant->stock);

        $payload = [
            'order_id' => $order->order_number,
            'status_code' => '202',
            'gross_amount' => '600000.00',
            'transaction_status' => 'expire',
            'payment_type' => 'bank_transfer',
            'signature_key' => $this->makeSignature($order->order_number, '202', '600000.00'),
        ];

        $this->postJson(route('webhooks.midtrans'), $payload)->assertStatus(200);

        $order->refresh();
        $this->assertSame('expired', $order->payment_status);
        $this->assertSame('cancelled', $order->status);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(5, $variant->fresh()->stock);

        // Duplicate expire webhook does not double restore stock
        $this->postJson(route('webhooks.midtrans'), $payload)->assertStatus(200);
        $this->assertSame(10, $product->fresh()->stock);
        $this->assertSame(5, $variant->fresh()->stock);
    }

    public function test_customer_can_sync_payment_status_from_midtrans_status_api(): void
    {
        [$order] = $this->createOrderWithStock(1, 'pending');
        $order->update(['payment_reference' => $order->order_number]);

        Http::fake([
            "https://api.sandbox.midtrans.com/v2/{$order->order_number}/status" => Http::response([
                'status_code' => '200',
                'order_id' => $order->order_number,
                'gross_amount' => '200000.00',
                'transaction_status' => 'settlement',
                'payment_type' => 'dana',
            ], 200),
        ]);

        $this->actingAs($this->customer, 'web');

        $this->post(route('landing.orders.payment-sync', $order))
            ->assertRedirect(route('landing.orders.show', $order))
            ->assertSessionHas('success');

        $order->refresh();
        $this->assertSame('paid', $order->payment_status);
        $this->assertSame('dana', $order->payment_method);
        $this->assertSame('processing', $order->status);
    }
}
