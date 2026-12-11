<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class OrderController extends Controller
{
    public function index(): View
    {
        $orders = Order::query()
            ->where('user_id', Auth::guard('web')->id())
            ->withCount('items')
            ->latest()
            ->paginate(10);

        return view('landing.orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order, MidtransService $midtrans): View
    {
        abort_if($order->user_id !== Auth::guard('web')->id(), 403);

        if ($request->filled('order_id') && $order->isPayable() && $midtrans->isConfigured()) {
            try {
                $order = $midtrans->syncTransactionStatus($order);
            } catch (Throwable) {
                // Keep view rendering gracefully if status API is temporarily unreachable.
            }
        }

        $order->load('items.product');
        $snapJsUrl = $midtrans->snapJsUrl();
        $midtransClientKey = (string) config('services.midtrans.client_key');
        $midtransConfigured = $midtrans->isConfigured();

        return view('landing.orders.show', compact(
            'order',
            'snapJsUrl',
            'midtransClientKey',
            'midtransConfigured'
        ));
    }
}
