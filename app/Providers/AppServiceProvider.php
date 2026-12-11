<?php

namespace App\Providers;

use App\Models\CartItem;
use App\Models\Concerns\FormatsRupiah;
use App\Models\Order;
use App\Models\Wishlist;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        View::composer(
            ['layouts.landing.header', 'landing.partials._product-card', 'landing.product'],
            function ($view): void {
                $userId = Auth::guard('web')->id();

                if (! $userId) {
                    $view->with([
                        'headerWishlistProductIds' => [],
                        'headerWishlistCount' => 0,
                        'headerCartItems' => collect(),
                        'headerCartCount' => 0,
                        'headerCartTotalFormatted' => FormatsRupiah::formatRupiah(0),
                    ]);

                    return;
                }

                $request = request();
                if (! $request->attributes->has('landing_header_summary')) {
                    $wishlistIds = Wishlist::query()
                        ->where('user_id', $userId)
                        ->pluck('product_id')
                        ->all();

                    $cartItems = CartItem::query()
                        ->with('product')
                        ->where('user_id', $userId)
                        ->whereHas('product', fn ($q) => $q->published())
                        ->latest()
                        ->get();

                    $cartCount = $cartItems->sum('quantity');
                    $cartTotal = $cartItems->sum(fn (CartItem $item) => $item->subtotal);

                    $request->attributes->set('landing_header_summary', [
                        'headerWishlistProductIds' => $wishlistIds,
                        'headerWishlistCount' => count($wishlistIds),
                        'headerCartItems' => $cartItems,
                        'headerCartCount' => $cartCount,
                        'headerCartTotalFormatted' => FormatsRupiah::formatRupiah($cartTotal),
                    ]);
                }

                $view->with($request->attributes->get('landing_header_summary'));
            }
        );

        View::composer('layouts.admin.header', function ($view): void {
            if (! Auth::guard('admin')->check()) {
                $view->with([
                    'adminPendingOrdersCount' => 0,
                    'adminLatestNotifications' => collect(),
                ]);

                return;
            }

            $request = request();
            if (! $request->attributes->has('admin_header_summary')) {
                $pendingCount = Order::query()->where('status', 'pending')->count();
                $latestOrders = Order::query()
                    ->with('user')
                    ->where(function ($q) {
                        $q->where('status', 'pending')
                            ->orWhere('payment_status', 'paid');
                    })
                    ->latest()
                    ->take(5)
                    ->get();

                $request->attributes->set('admin_header_summary', [
                    'adminPendingOrdersCount' => $pendingCount,
                    'adminLatestNotifications' => $latestOrders,
                ]);
            }

            $view->with($request->attributes->get('admin_header_summary'));
        });
    }
}
