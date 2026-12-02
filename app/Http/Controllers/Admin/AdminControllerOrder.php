<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdminControllerOrder extends Controller
{
    public function index(Request $request): View
    {
        $query = Order::query()
            ->with('user')
            ->withCount('items')
            ->latest();

        if ($request->filled('search')) {
            $search = trim((string) $request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('order_number', 'like', "%{$search}%")
                    ->orWhere('recipient_name', 'like', "%{$search}%")
                    ->orWhere('recipient_email', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%"));
            });
        }

        if ($request->filled('status') && array_key_exists((string) $request->input('status'), Order::STATUSES)) {
            $query->where('status', $request->input('status'));
        }

        $orders = $query->paginate(10)->withQueryString();

        $statusCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $counts = ['all' => array_sum($statusCounts)];
        foreach (array_keys(Order::STATUSES) as $statusKey) {
            $counts[$statusKey] = (int) ($statusCounts[$statusKey] ?? 0);
        }

        $statuses = Order::STATUSES;

        return view('admin.order', compact('orders', 'counts', 'statuses'));
    }

    public function show(Order $order): View
    {
        $order->load(['user', 'items.product']);
        $statuses = Order::STATUSES;

        return view('admin.order-detail', compact('order', 'statuses'));
    }

    public function updateStatus(UpdateOrderStatusRequest $request, Order $order): RedirectResponse
    {
        $newStatus = $request->validated()['status'];

        try {
            DB::transaction(function () use ($order, $newStatus): void {
                $lockedOrder = Order::query()
                    ->with('items')
                    ->lockForUpdate()
                    ->findOrFail($order->id);

                $oldStatus = $lockedOrder->status;
                if ($oldStatus === $newStatus) {
                    return;
                }

                if ($oldStatus !== 'cancelled' && $newStatus === 'cancelled') {
                    $this->restoreOrderStock($lockedOrder);
                } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                    $this->deductOrderStock($lockedOrder);
                }

                $lockedOrder->update(['status' => $newStatus]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status pesanan {$order->order_number} berhasil diperbarui menjadi " . Order::STATUSES[$newStatus] . '.');
    }

    private function restoreOrderStock(Order $order): void
    {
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

    private function deductOrderStock(Order $order): void
    {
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
