<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\MidtransService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request, MidtransService $midtrans): JsonResponse
    {
        $payload = $request->all();

        if (! $midtrans->verifySignature($payload)) {
            Log::warning('Midtrans webhook invalid signature.', [
                'order_id' => $payload['order_id'] ?? null,
            ]);

            return response()->json(['message' => 'Invalid signature.'], 403);
        }

        $reference = (string) ($payload['order_id'] ?? '');
        $order = Order::query()
            ->where('payment_reference', $reference)
            ->orWhere('order_number', $reference)
            ->first();

        if (! $order) {
            return response()->json(['message' => 'Order not found.'], 404);
        }

        try {
            $midtrans->applyGatewayUpdate($order, $payload);
        } catch (RuntimeException $e) {
            Log::warning('Midtrans webhook rejected: ' . $e->getMessage(), [
                'order_id' => $reference,
            ]);

            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => 'Notification processed.']);
    }
}
