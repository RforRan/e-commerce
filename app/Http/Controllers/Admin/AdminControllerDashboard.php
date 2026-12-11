<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Concerns\FormatsRupiah;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Services\AdminAnalyticsService;
use Illuminate\Contracts\View\View;

class AdminControllerDashboard extends Controller
{
    public function index(AdminAnalyticsService $analytics): View
    {
        $totalOrders = Order::query()->count();
        $pendingOrdersCount = Order::query()->where('status', 'pending')->count();
        $paidOrdersCount = Order::query()->where('payment_status', 'paid')->count();

        $totalRevenue = (float) $analytics->revenueEligibleQuery()->sum('total_amount');
        $formattedRevenue = FormatsRupiah::formatRupiah($totalRevenue);

        $publishedProductsCount = Product::query()->where('status', 'published')->count();
        $lowStockCount = Product::query()->where('stock', '<=', 5)->count();

        $totalCustomers = User::query()->count();
        $newCustomersThisMonth = User::query()
            ->where('created_at', '>=', now()->startOfMonth())
            ->count();

        $monthlyTrend = $analytics->monthlyTrend(6);
        $statusDistribution = $analytics->statusDistribution();
        $topProducts = $analytics->topSellingProducts(5);

        $lowStockProducts = Product::query()
            ->with('category')
            ->where('stock', '<=', 5)
            ->orderBy('stock')
            ->limit(5)
            ->get();

        $recentOrders = Order::query()
            ->with('user')
            ->withCount('items')
            ->latest()
            ->limit(8)
            ->get();

        return view('admin.dashboard', compact(
            'totalOrders',
            'pendingOrdersCount',
            'paidOrdersCount',
            'formattedRevenue',
            'publishedProductsCount',
            'lowStockCount',
            'totalCustomers',
            'newCustomersThisMonth',
            'monthlyTrend',
            'statusDistribution',
            'topProducts',
            'lowStockProducts',
            'recentOrders',
        ));
    }
}
