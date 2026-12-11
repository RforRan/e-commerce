<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concerns\FormatsRupiah;
use App\Services\AdminAnalyticsService;
use Illuminate\Contracts\View\View;

class AdminControllerChart extends Controller
{
    public function index(AdminAnalyticsService $analytics): View
    {
        $monthlyTrend = $analytics->monthlyTrend(12);
        $statusDistribution = $analytics->statusDistribution();
        $paymentDistribution = $analytics->paymentMethodDistribution();
        $topProducts = $analytics->topSellingProducts(5);

        $totalRevenue12Months = array_sum($monthlyTrend['revenues']);
        $totalOrders12Months = array_sum($monthlyTrend['orders']);
        $averageOrderValue = $totalOrders12Months > 0
            ? $totalRevenue12Months / $totalOrders12Months
            : 0;

        $summary = [
            'revenue' => FormatsRupiah::formatRupiah($totalRevenue12Months),
            'orders' => $totalOrders12Months,
            'average' => FormatsRupiah::formatRupiah($averageOrderValue),
        ];

        return view('admin.chart', compact(
            'monthlyTrend',
            'statusDistribution',
            'paymentDistribution',
            'topProducts',
            'summary',
        ));
    }
}
