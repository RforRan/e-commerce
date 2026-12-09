<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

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

    public function show(Order $order): View
    {
        abort_if($order->user_id !== Auth::guard('web')->id(), 403);

        $order->load('items.product');

        return view('landing.orders.show', compact('order'));
    }
}
