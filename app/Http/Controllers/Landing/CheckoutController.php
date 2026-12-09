<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Landing\StoreOrderRequest;
use App\Models\CartItem;
use App\Models\Concerns\FormatsRupiah;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use RuntimeException;

class CheckoutController extends Controller
{
    public function index(): View|RedirectResponse
    {
        $user = Auth::guard('web')->user();

        $cartItems = CartItem::query()
            ->with(['product.variants'])
            ->where('user_id', $user->id)
            ->whereHas('product', fn ($q) => $q->published())
            ->latest()
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()
                ->route('landing.cart')
                ->with('error', 'Keranjang belanja Anda masih kosong.');
        }

        $subtotal = $cartItems->sum(fn (CartItem $item) => $item->subtotal);
        $formattedSubtotal = FormatsRupiah::formatRupiah($subtotal);

        return view('landing.checkout', compact('cartItems', 'subtotal', 'formattedSubtotal', 'user'));
    }

    public function store(StoreOrderRequest $request): RedirectResponse
    {
        $user = Auth::guard('web')->user();
        $data = $request->validated();

        try {
            $order = DB::transaction(function () use ($user, $data) {
                $cartItems = CartItem::query()
                    ->where('user_id', $user->id)
                    ->get();

                if ($cartItems->isEmpty()) {
                    throw new RuntimeException('Keranjang belanja Anda masih kosong.');
                }

                $totalAmount = 0;
                $orderItemsPayload = [];

                foreach ($cartItems as $cartItem) {
                    $product = Product::query()
                        ->published()
                        ->lockForUpdate()
                        ->find($cartItem->product_id);

                    if (! $product) {
                        throw new RuntimeException('Salah satu produk di keranjang sudah tidak tersedia.');
                    }

                    $variant = null;
                    if ($cartItem->size !== null) {
                        $variant = ProductVariant::query()
                            ->where('product_id', $product->id)
                            ->where('size', $cartItem->size)
                            ->lockForUpdate()
                            ->first();

                        if (! $variant || $variant->stock < $cartItem->quantity) {
                            throw new RuntimeException("Stok {$product->name} ukuran {$cartItem->size} tidak mencukupi.");
                        }
                    }

                    if ($product->stock < $cartItem->quantity) {
                        throw new RuntimeException("Stok {$product->name} tidak mencukupi.");
                    }

                    $unitPrice = (float) $product->regular_price;
                    $lineSubtotal = $unitPrice * $cartItem->quantity;
                    $totalAmount += $lineSubtotal;

                    $orderItemsPayload[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'size' => $cartItem->size,
                        'unit_price' => $unitPrice,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $lineSubtotal,
                    ];

                    $product->decrement('stock', $cartItem->quantity);

                    if ($variant) {
                        $variant->decrement('stock', $cartItem->quantity);
                    }
                }

                $order = Order::query()->create([
                    'user_id' => $user->id,
                    'order_number' => $this->generateOrderNumber(),
                    'recipient_name' => $data['recipient_name'],
                    'recipient_email' => $data['recipient_email'],
                    'recipient_phone' => $data['recipient_phone'],
                    'shipping_address' => $data['shipping_address'],
                    'city' => $data['city'],
                    'postal_code' => $data['postal_code'] ?? null,
                    'notes' => $data['notes'] ?? null,
                    'total_amount' => $totalAmount,
                    'status' => 'pending',
                ]);

                $order->items()->createMany($orderItemsPayload);

                CartItem::query()->where('user_id', $user->id)->delete();

                return $order;
            });
        } catch (RuntimeException $e) {
            return redirect()
                ->route('landing.cart')
                ->with('error', $e->getMessage());
        }

        return redirect()
            ->route('landing.orders.show', $order)
            ->with('success', "Pesanan {$order->order_number} berhasil dibuat!");
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'ORD-' . now()->format('Ymd') . '-' . strtoupper(Str::random(6));
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
