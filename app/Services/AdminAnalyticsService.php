<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderItem;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Collection;

class AdminAnalyticsService
{
    public function revenueEligibleQuery(): Builder
    {
        return Order::query()
            ->where('status', '!=', 'cancelled')
            ->where(function (Builder $q): void {
                $q->where('payment_status', 'paid')
                    ->orWhereIn('status', ['processing', 'shipped', 'completed']);
            });
    }

    /**
     * Build continuous monthly revenue and order counts for ApexCharts (MySQL & SQLite safe).
     *
     * @return array{labels: array<int, string>, revenues: array<int, int>, orders: array<int, int>}
     */
    public function monthlyTrend(int $months = 6): array
    {
        $start = Carbon::now()->startOfMonth()->subMonths(max($months - 1, 0));

        $orders = Order::query()
            ->where('created_at', '>=', $start)
            ->where('status', '!=', 'cancelled')
            ->get(['created_at', 'total_amount', 'status', 'payment_status']);

        $grouped = $orders->groupBy(fn (Order $order): string => $order->created_at?->format('Y-m') ?? '');

        $labels = [];
        $revenues = [];
        $orderCounts = [];

        for ($i = 0; $i < $months; $i++) {
            $month = $start->copy()->addMonths($i);
            $key = $month->format('Y-m');
            $bucket = $grouped->get($key, collect());

            $revenue = $bucket->filter(function (Order $order): bool {
                return $order->payment_status === 'paid'
                    || in_array($order->status, ['processing', 'shipped', 'completed'], true);
            })->sum(fn (Order $order): float => (float) $order->total_amount);

            $labels[] = $month->format('M Y');
            $revenues[] = (int) round($revenue);
            $orderCounts[] = $bucket->count();
        }

        return [
            'labels' => $labels,
            'revenues' => $revenues,
            'orders' => $orderCounts,
        ];
    }

    /**
     * @return array{labels: array<int, string>, counts: array<int, int>, keys: array<int, string>}
     */
    public function statusDistribution(): array
    {
        $rawCounts = Order::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->all();

        $labels = [];
        $counts = [];
        $keys = [];

        foreach (Order::STATUSES as $key => $label) {
            $keys[] = $key;
            $labels[] = $label;
            $counts[] = (int) ($rawCounts[$key] ?? 0);
        }

        return [
            'keys' => $keys,
            'labels' => $labels,
            'counts' => $counts,
        ];
    }

    /**
     * @return array{labels: array<int, string>, counts: array<int, int>}
     */
    public function paymentMethodDistribution(): array
    {
        $rows = Order::query()
            ->where('status', '!=', 'cancelled')
            ->selectRaw("COALESCE(NULLIF(payment_method, ''), 'belum_dibayar') as method, COUNT(*) as total")
            ->groupBy('method')
            ->orderByDesc('total')
            ->get();

        $labels = [];
        $counts = [];

        foreach ($rows as $row) {
            $method = (string) $row->method;
            $labels[] = $method === 'belum_dibayar'
                ? 'Belum Dibayar'
                : strtoupper(str_replace('_', ' ', $method));
            $counts[] = (int) $row->total;
        }

        return [
            'labels' => $labels,
            'counts' => $counts,
        ];
    }

    public function topSellingProducts(int $limit = 5): Collection
    {
        return OrderItem::query()
            ->whereHas('order', fn (Builder $q) => $q->where('status', '!=', 'cancelled'))
            ->selectRaw('product_name, SUM(quantity) as total_qty, SUM(subtotal) as total_revenue')
            ->groupBy('product_name')
            ->orderByDesc('total_qty')
            ->limit($limit)
            ->get();
    }
}
