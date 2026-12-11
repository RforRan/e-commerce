<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concerns\FormatsRupiah;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminControllerData extends Controller
{
    public function index(Request $request): View
    {
        $orders = $this->filteredOrdersQuery($request)
            ->limit(500)
            ->get();

        $totalOrders = $orders->count();
        $totalRevenue = $orders
            ->where('status', '!=', 'cancelled')
            ->sum(fn (Order $order): float => (float) $order->total_amount);

        $formattedTotalRevenue = FormatsRupiah::formatRupiah($totalRevenue);
        $statuses = Order::STATUSES;
        $paymentStatuses = Order::PAYMENT_STATUSES;

        return view('admin.data', compact(
            'orders',
            'totalOrders',
            'formattedTotalRevenue',
            'statuses',
            'paymentStatuses',
        ));
    }

    public function export(Request $request): StreamedResponse
    {
        $orders = $this->filteredOrdersQuery($request)->get();
        $filename = 'sales-report-' . now()->format('Ymd-His') . '.csv';

        return response()->streamDownload(function () use ($orders): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            // UTF-8 BOM for proper Excel rendering
            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'Order Number',
                'Tanggal',
                'Customer',
                'Email',
                'Kota',
                'Total Item',
                'Total (Rp)',
                'Status Order',
                'Status Pembayaran',
                'Metode Bayar',
                'Dibayar Pada',
            ]);

            foreach ($orders as $order) {
                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at?->format('Y-m-d H:i:s') ?? '-',
                    $order->recipient_name,
                    $order->recipient_email,
                    $order->city,
                    (int) $order->items_count,
                    (int) round((float) $order->total_amount),
                    $order->status_label,
                    $order->payment_status_label,
                    $order->payment_method ? strtoupper($order->payment_method) : '-',
                    $order->paid_at?->format('Y-m-d H:i:s') ?? '-',
                ]);
            }

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function filteredOrdersQuery(Request $request): Builder
    {
        $query = Order::query()
            ->with('user')
            ->withCount('items')
            ->latest();

        if ($request->filled('from')) {
            $query->whereDate('created_at', '>=', (string) $request->input('from'));
        }

        if ($request->filled('to')) {
            $query->whereDate('created_at', '<=', (string) $request->input('to'));
        }

        if ($request->filled('status') && array_key_exists((string) $request->input('status'), Order::STATUSES)) {
            $query->where('status', (string) $request->input('status'));
        }

        if ($request->filled('payment_status') && array_key_exists((string) $request->input('payment_status'), Order::PAYMENT_STATUSES)) {
            $query->where('payment_status', (string) $request->input('payment_status'));
        }

        return $query;
    }
}
