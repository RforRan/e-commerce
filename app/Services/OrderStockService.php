<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use RuntimeException;

class OrderStockService
{
    /**
     * Restore product and variant stock when an active order is cancelled or expires.
     */
    public function restore(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            if (! $item->product_id) {
                continue;
            }

            $product = Product::query()->lockForUpdate()->find($item->product_id);
            $product?->increment('stock', $item->quantity);

            if ($item->size !== null) {
                $variant = ProductVariant::query()
                    ->where('product_id', $item->product_id)
                    ->where('size', $item->size)
                    ->lockForUpdate()
                    ->first();
                $variant?->increment('stock', $item->quantity);
            }
        }
    }

    /**
     * Deduct product and variant stock when a cancelled order is reactivated.
     */
    public function deduct(Order $order): void
    {
        $order->loadMissing('items');

        foreach ($order->items as $item) {
            if (! $item->product_id) {
                throw new RuntimeException("Produk {$item->product_name} sudah dihapus sehingga pesanan tidak dapat diaktifkan kembali.");
            }

            $product = Product::query()->lockForUpdate()->find($item->product_id);
            if (! $product || $product->stock < $item->quantity) {
                throw new RuntimeException("Stok {$item->product_name} tidak mencukupi untuk mengaktifkan kembali pesanan.");
            }

            if ($item->size !== null) {
                $variant = ProductVariant::query()
                    ->where('product_id', $item->product_id)
                    ->where('size', $item->size)
                    ->lockForUpdate()
                    ->first();

                if (! $variant || $variant->stock < $item->quantity) {
                    throw new RuntimeException("Stok {$item->product_name} ukuran {$item->size} tidak mencukupi.");
                }

                $variant->decrement('stock', $item->quantity);
            }

            $product->decrement('stock', $item->quantity);
        }
    }
}
