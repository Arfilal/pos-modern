<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class XenditWebhookController extends Controller
{
    public function __construct(protected OrderService $orderService) {}

    public function __invoke(Request $request): JsonResponse
    {
        // Verifikasi callback token jika dikonfigurasi (disarankan di production).
        $expected = (string) (config('xendit.callback_token') ?? '');
        if ($expected !== '' && $request->header('x-callback-token') !== $expected) {
            return response()->json(['message' => 'Token tidak valid'], 403);
        }

        $externalId = $request->input('external_id');
        $status = $request->input('status');

        if (! $externalId) {
            return response()->json(['message' => 'external_id tidak ada'], 422);
        }

        $order = Order::where('invoice_number', $externalId)
            ->orWhere('xendit_invoice_id', $request->input('id'))
            ->first();

        if (! $order) {
            Log::warning('Webhook Xendit: order tidak ditemukan', ['external_id' => $externalId]);

            return response()->json(['message' => 'Order tidak ditemukan'], 404);
        }

        if ($status === 'PAID') {
            $this->orderService->markAsPaid($order, $order->cashier_id ?? $order->user_id);
        } elseif (in_array($status, ['EXPIRED', 'FAILED'], true) && $order->payment_status === 'pending') {
            $order->update(['payment_status' => 'expired']);
        }

        return response()->json(['message' => 'OK']);
    }
}
