<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class MidtransService
{
    public function __construct(private readonly OrderStockService $stockService)
    {
    }

    public function isConfigured(): bool
    {
        return filled(config('services.midtrans.server_key'))
            && filled(config('services.midtrans.client_key'));
    }

    public function snapJsUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private function snapBaseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://app.midtrans.com'
            : 'https://app.sandbox.midtrans.com';
    }

    private function apiBaseUrl(): string
    {
        return config('services.midtrans.is_production')
            ? 'https://api.midtrans.com'
            : 'https://api.sandbox.midtrans.com';
    }

    /**
     * Request (or reuse active) Snap token & redirect URL for the given order.
     */
    public function createSnapTransaction(Order $order): Order
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial Midtrans Sandbox belum diisi pada file .env.');
        }

        if (! $order->isPayable()) {
            throw new RuntimeException('Pesanan ini sudah lunas atau telah dibatalkan.');
        }

        if (($order->payment_status ?? 'unpaid') === 'pending' && filled($order->payment_token) && filled($order->payment_url)) {
            return $order;
        }

        $order->loadMissing('items');

        $needsNewReference = filled($order->payment_reference)
            && in_array($order->payment_status, ['expired', 'failed', 'cancelled'], true);

        $reference = $needsNewReference
            ? $order->order_number . '-' . Str::upper(Str::random(4))
            : ($order->payment_reference ?: $order->order_number);

        $grossAmount = (int) round((float) $order->total_amount);

        $itemDetails = $order->items->map(function ($item): array {
            $name = $item->size ? "{$item->product_name} ({$item->size})" : $item->product_name;

            return [
                'id' => (string) ($item->product_id ?? $item->id),
                'price' => (int) round((float) $item->unit_price),
                'quantity' => (int) $item->quantity,
                'name' => Str::limit($name, 50, ''),
            ];
        })->values()->all();

        $itemsTotal = collect($itemDetails)->sum(fn (array $item) => $item['price'] * $item['quantity']);
        if ($itemDetails === [] || $itemsTotal !== $grossAmount) {
            $itemDetails = [[
                'id' => $order->order_number,
                'price' => $grossAmount,
                'quantity' => 1,
                'name' => Str::limit("Order {$order->order_number}", 50, ''),
            ]];
        }

        $payload = [
            'transaction_details' => [
                'order_id' => $reference,
                'gross_amount' => $grossAmount,
            ],
            'item_details' => $itemDetails,
            'customer_details' => [
                'first_name' => Str::limit($order->recipient_name, 50, ''),
                'email' => $order->recipient_email,
                'phone' => $order->recipient_phone,
                'shipping_address' => [
                    'first_name' => Str::limit($order->recipient_name, 50, ''),
                    'phone' => $order->recipient_phone,
                    'address' => Str::limit($order->shipping_address, 200, ''),
                    'city' => $order->city,
                    'postal_code' => $order->postal_code ?? '',
                    'country_code' => 'IDN',
                ],
            ],
            'callbacks' => [
                'finish' => route('landing.orders.show', $order),
            ],
        ];

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->post("{$this->snapBaseUrl()}/snap/v1/transactions", $payload);

        if (! $response->successful()) {
            $message = $response->json('error_messages.0')
                ?? $response->json('status_message')
                ?? 'Gagal menghubungi Midtrans Snap API.';
            throw new RuntimeException($message);
        }

        $data = $response->json();

        $order->update([
            'payment_gateway' => 'midtrans',
            'payment_status' => 'pending',
            'payment_reference' => $reference,
            'payment_token' => $data['token'] ?? null,
            'payment_url' => $data['redirect_url'] ?? null,
        ]);

        return $order->fresh(['items']);
    }

    /**
     * Validate Midtrans webhook notification SHA-512 signature.
     * Uses raw gross_amount string from payload to match Midtrans decimal formatting.
     */
    public function verifySignature(array $payload): bool
    {
        $serverKey = (string) config('services.midtrans.server_key');
        if ($serverKey === '') {
            return false;
        }

        $orderId = (string) ($payload['order_id'] ?? '');
        $statusCode = (string) ($payload['status_code'] ?? '');
        $grossAmount = (string) ($payload['gross_amount'] ?? '');
        $signatureKey = (string) ($payload['signature_key'] ?? '');

        if ($orderId === '' || $statusCode === '' || $grossAmount === '' || $signatureKey === '') {
            return false;
        }

        $expected = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        return hash_equals($expected, $signatureKey);
    }

    /**
     * Actively query Midtrans Status API (helpful on localhost without public webhook tunneling).
     */
    public function syncTransactionStatus(Order $order): Order
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Kredensial Midtrans Sandbox belum diisi pada file .env.');
        }

        $reference = $order->payment_reference ?: $order->order_number;

        $response = Http::withBasicAuth((string) config('services.midtrans.server_key'), '')
            ->acceptJson()
            ->timeout(15)
            ->get("{$this->apiBaseUrl()}/v2/{$reference}/status");

        if ($response->status() === 404 || (string) $response->json('status_code') === '404') {
            return $order;
        }

        if (! $response->successful()) {
            $message = $response->json('status_message') ?? 'Gagal memeriksa status transaksi Midtrans.';
            throw new RuntimeException($message);
        }

        $data = $response->json();
        if (! is_array($data) || ! isset($data['transaction_status'])) {
            return $order;
        }

        return $this->applyGatewayUpdate($order, $data);
    }

    /**
     * Idempotently apply Midtrans transaction status updates and sync order fulfillment + stock.
     */
    public function applyGatewayUpdate(Order $order, array $payload): Order
    {
        if (isset($payload['gross_amount']) && abs((float) $payload['gross_amount'] - (float) $order->total_amount) >= 0.01) {
            throw new RuntimeException('Nominal pembayaran tidak sesuai dengan total pesanan.');
        }

        return DB::transaction(function () use ($order, $payload): Order {
            $lockedOrder = Order::query()
                ->with('items')
                ->lockForUpdate()
                ->findOrFail($order->id);

            if (($lockedOrder->payment_status ?? 'unpaid') === 'paid') {
                return $lockedOrder;
            }

            $transactionStatus = (string) ($payload['transaction_status'] ?? '');
            $fraudStatus = $payload['fraud_status'] ?? null;

            $mappedPaymentStatus = match ($transactionStatus) {
                'capture' => $fraudStatus === 'challenge'
                    ? 'pending'
                    : ($fraudStatus === 'accept' || $fraudStatus === null ? 'paid' : 'failed'),
                'settlement' => 'paid',
                'pending' => 'pending',
                'expire' => 'expired',
                'cancel' => 'cancelled',
                'deny' => 'failed',
                default => $lockedOrder->payment_status ?? 'unpaid',
            };

            $updates = [
                'payment_gateway' => 'midtrans',
                'payment_status' => $mappedPaymentStatus,
                'payment_method' => $payload['payment_type'] ?? $lockedOrder->payment_method,
            ];

            if ($mappedPaymentStatus === 'paid') {
                $updates['paid_at'] = $lockedOrder->paid_at ?? now();
                if ($lockedOrder->status === 'pending') {
                    $updates['status'] = 'processing';
                }
            } elseif (in_array($mappedPaymentStatus, ['expired', 'cancelled', 'failed'], true)) {
                if ($lockedOrder->status !== 'cancelled') {
                    $this->stockService->restore($lockedOrder);
                    $updates['status'] = 'cancelled';
                }
            }

            $lockedOrder->update($updates);

            return $lockedOrder->fresh(['items']);
        });
    }
}
