<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

/**
 * Integrasi Xendit Invoice API (https://api.xendit.co/v2/invoices).
 *
 * Jika XENDIT_SECRET_KEY kosong (mode demo/lokal), service mengembalikan
 * invoice simulasi (mock) yang URL-nya mengarah ke halaman pembayaran
 * simulasi internal, sehingga alur checkout -> webhook -> potong stok
 * tetap bisa diuji tanpa akun Xendit.
 */
class XenditService
{
    public function isConfigured(): bool
    {
        return ! empty(config('xendit.secret_key'));
    }

    /**
     * Buat invoice Xendit untuk order. Mengembalikan [id, url].
     *
     * @return array{invoice_id: string, invoice_url: string}
     */
    public function createInvoice(Order $order): array
    {
        if (! $this->isConfigured()) {
            $invoiceId = 'mock_'.$order->invoice_number;

            return [
                'invoice_id' => $invoiceId,
                'invoice_url' => route('pay.mock', ['invoiceNumber' => $order->invoice_number]),
            ];
        }

        $payerEmail = $order->user?->email ?? 'pembeli@pos.com';

        $response = Http::withBasicAuth((string) config('xendit.secret_key'), '')
            ->acceptJson()
            ->post(rtrim((string) config('xendit.api_base'), '/').'/v2/invoices', [
                'external_id' => $order->invoice_number,
                'amount' => (float) $order->total_amount,
                'payer_email' => $payerEmail,
                'description' => 'Pembayaran '.$order->invoice_number.' - POS Modern',
                'success_redirect_url' => config('xendit.success_redirect'),
                'failure_redirect_url' => config('xendit.success_redirect'),
                'invoice_duration' => 86400,
            ]);

        if (! $response->successful()) {
            Log::error('Xendit create invoice gagal', [
                'invoice_number' => $order->invoice_number,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new RuntimeException('Gagal membuat invoice Xendit: '.$response->body());
        }

        $data = $response->json();

        return [
            'invoice_id' => (string) ($data['id'] ?? ''),
            'invoice_url' => (string) ($data['invoice_url'] ?? ''),
        ];
    }
}
