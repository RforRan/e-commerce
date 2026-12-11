<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateOrderStatusRequest;
use App\Models\Order;
use App\Services\OrderStockService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class AdminControllerOrder extends Controller
{
    public function __construct(private readonly OrderStockService $stockService)
    {
    }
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
                    $this->stockService->restore($lockedOrder);
                } elseif ($oldStatus === 'cancelled' && $newStatus !== 'cancelled') {
                    $this->stockService->deduct($lockedOrder);
                }

                $lockedOrder->update(['status' => $newStatus]);
            });
        } catch (RuntimeException $e) {
            return back()->with('error', $e->getMessage());
        }

        return back()->with('success', "Status pesanan {$order->order_number} berhasil diperbarui menjadi " . Order::STATUSES[$newStatus] . '.');
    }
}
