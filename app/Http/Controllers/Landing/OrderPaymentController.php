<?php

namespace App\Http\Controllers\Landing;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use RuntimeException;

class OrderPaymentController extends Controller
{
    public function pay(Request $request, Order $order, MidtransService $midtrans): JsonResponse|RedirectResponse
    {
        abort_if($order->user_id !== Auth::guard('web')->id(), 403);

        try {
            $order = $midtrans->createSnapTransaction($order);
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()
                ->route('landing.orders.show', $order)
                ->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'snap_token' => $order->payment_token,
                'redirect_url' => $order->payment_url,
            ]);
        }

        return redirect()->away((string) $order->payment_url);
    }

    public function sync(Request $request, Order $order, MidtransService $midtrans): JsonResponse|RedirectResponse
    {
        abort_if($order->user_id !== Auth::guard('web')->id(), 403);

        try {
            $updated = $midtrans->syncTransactionStatus($order);
        } catch (RuntimeException $e) {
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return redirect()
                ->route('landing.orders.show', $order)
                ->with('error', $e->getMessage());
        }

        if ($request->expectsJson()) {
            return response()->json([
                'payment_status' => $updated->payment_status,
                'order_status' => $updated->status,
            ]);
        }

        $message = $updated->payment_status === 'paid'
            ? 'Pembayaran berhasil dikonfirmasi! Pesanan Anda sedang diproses.'
            : "Status pembayaran saat ini: {$updated->payment_status_label}.";

        return redirect()
            ->route('landing.orders.show', $updated)
            ->with($updated->payment_status === 'paid' ? 'success' : 'error', $message);
    }
}
