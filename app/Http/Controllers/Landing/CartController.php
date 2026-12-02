<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Http\Requests\Landing\AddToCartRequest;
use App\Http\Requests\Landing\UpdateCartRequest;
use App\Models\CartItem;
use App\Models\Concerns\FormatsRupiah;
use App\Models\Product;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index(): View
    {
        $cartItems = CartItem::query()
            ->with(['product.category', 'product.variants'])
            ->where('user_id', Auth::guard('web')->id())
            ->whereHas('product', fn ($q) => $q->published())
            ->latest()
            ->get();

        $subtotal = $cartItems->sum(fn (CartItem $item) => $item->subtotal);
        $formattedSubtotal = FormatsRupiah::formatRupiah($subtotal);

        return view('landing.cart', compact('cartItems', 'subtotal', 'formattedSubtotal'));
    }

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $product = Product::query()
            ->published()
            ->with('variants')
            ->findOrFail($data['product_id']);

        $quantity = max(1, (int) ($data['quantity'] ?? 1));
        $size = $data['size'] ?? null;

        if ($product->variants->isNotEmpty()) {
            $variant = $size
                ? $product->variants->firstWhere('size', $size)
                : ($product->variants->firstWhere('stock', '>', 0) ?? $product->variants->first());

            if (! $variant) {
                return back()->with('error', 'Ukuran produk yang dipilih tidak tersedia.');
            }

            $size = $variant->size;
            $availableStock = min($product->stock, $variant->stock);
        } else {
            $size = null;
            $availableStock = $product->stock;
        }

        $userId = Auth::guard('web')->id();

        $cartItem = CartItem::query()
            ->where('user_id', $userId)
            ->where('product_id', $product->id)
            ->when($size === null, fn ($q) => $q->whereNull('size'), fn ($q) => $q->where('size', $size))
            ->first();

        $newQuantity = ($cartItem?->quantity ?? 0) + $quantity;

        if ($availableStock < 1 || $newQuantity > $availableStock) {
            return back()->with('error', "Stok tidak mencukupi (tersedia: {$availableStock}).");
        }

        if ($cartItem) {
            $cartItem->update(['quantity' => $newQuantity]);
        } else {
            CartItem::query()->create([
                'user_id' => $userId,
                'product_id' => $product->id,
                'size' => $size,
                'quantity' => $quantity,
            ]);
        }

        return back()->with('success', 'Produk berhasil ditambahkan ke keranjang.');
    }

    public function update(UpdateCartRequest $request): RedirectResponse
    {
        $userId = Auth::guard('web')->id();
        $quantities = $request->validated()['quantities'];

        $cartItems = CartItem::query()
            ->with(['product.variants'])
            ->where('user_id', $userId)
            ->whereIn('id', array_keys($quantities))
            ->get()
            ->keyBy('id');

        foreach ($quantities as $itemId => $qty) {
            $item = $cartItems->get((int) $itemId);
            if (! $item || ! $item->product) {
                continue;
            }

            $qty = (int) $qty;
            if ($qty <= 0) {
                $item->delete();
                continue;
            }

            $availableStock = $this->resolveAvailableStock($item->product, $item->size);
            if ($qty > $availableStock) {
                return back()->with('error', "Stok untuk {$item->product->name} hanya tersedia {$availableStock}.");
            }

            $item->update(['quantity' => $qty]);
        }

        return redirect()->route('landing.cart')->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(CartItem $cartItem): RedirectResponse
    {
        abort_if($cartItem->user_id !== Auth::guard('web')->id(), 403);

        $cartItem->delete();

        return back()->with('success', 'Item dihapus dari keranjang.');
    }

    private function resolveAvailableStock(Product $product, ?string $size): int
    {
        if ($product->variants->isEmpty()) {
            return $product->stock;
        }

        $variant = $product->variants->firstWhere('size', $size);

        return $variant ? min($product->stock, $variant->stock) : 0;
    }
}
