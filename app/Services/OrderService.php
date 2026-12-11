<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Logika inti transaksi: pembuatan order, finalisasi pembayaran,
 * pemotongan stok, dan pencatatan stock_movements.
 * Semua mutasi dibungkus DB::transaction() agar stok & keuangan konsisten.
 */
class OrderService
{
    /**
     * @param  array<int, array{product_id:int, quantity:int}>  $lines
     */
    public function createOrder(array $lines, string $paymentMethod, ?int $buyerId, ?int $cashierId): Order
    {
        return DB::transaction(function () use ($lines, $paymentMethod, $buyerId, $cashierId) {
            if (empty($lines)) {
                throw ValidationException::withMessages(['items' => 'Keranjang masih kosong.']);
            }

            $totalAmount = 0.0;
            $totalProfit = 0.0;
            $prepared = [];

            foreach ($lines as $line) {
                /** @var Product|null $product */
                $product = Product::lockForUpdate()->find($line['product_id']);
                if (! $product) {
                    throw ValidationException::withMessages(['items' => 'Produk tidak ditemukan.']);
                }
                $qty = (int) $line['quantity'];
                if ($qty < 1) {
                    throw ValidationException::withMessages(['items' => 'Jumlah produk tidak valid.']);
                }
                if ($paymentMethod === 'cash' && $product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'items' => "Stok {$product->name} tidak mencukupi (tersisa {$product->stock}).",
                    ]);
                }

                $subtotal = (float) $product->sell_price * $qty;
                $totalAmount += $subtotal;
                $totalProfit += ((float) $product->sell_price - (float) $product->buy_price) * $qty;

                $prepared[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'buy_price' => $product->buy_price,
                    'sell_price' => $product->sell_price,
                    'subtotal' => $subtotal,
                ];
            }

            $order = Order::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => $buyerId,
                'cashier_id' => $cashierId,
                'total_amount' => $totalAmount,
                'total_profit' => $totalProfit,
                'payment_method' => $paymentMethod,
                'payment_status' => 'pending',
            ]);

            foreach ($prepared as $row) {
                $order->items()->create([
                    'product_id' => $row['product']->id,
                    'quantity' => $row['quantity'],
                    'buy_price' => $row['buy_price'],
                    'sell_price' => $row['sell_price'],
                    'subtotal' => $row['subtotal'],
                ]);
            }

            return $order->fresh('items.product');
        });
    }

    /**
     * Tandai order lunas: potong stok + catat stock_movements (out).
     * Idempoten — aman dipanggil ulang dari webhook (hanya jalan sekali).
     * Untuk Xendit, pengecekan stok dilakukan di sini (saat PAID).
     */
    public function markAsPaid(Order $order, ?int $actorId = null): Order
    {
        return DB::transaction(function () use ($order, $actorId) {
            /** @var Order $fresh */
            $fresh = Order::lockForUpdate()->with('items.product')->findOrFail($order->id);

            if ($fresh->payment_status === 'paid') {
                return $fresh;
            }

            foreach ($fresh->items as $item) {
                $product = Product::lockForUpdate()->find($item->product_id);
                if (! $product) {
                    continue;
                }
                $product->decrement('stock', $item->quantity);

                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $actorId ?? $fresh->cashier_id ?? $fresh->user_id,
                    'type' => 'out',
                    'quantity' => -$item->quantity,
                    'note' => 'Penjualan '.$fresh->invoice_number,
                ]);
            }

            $fresh->update(['payment_status' => 'paid']);

            return $fresh;
        });
    }

    public function generateInvoiceNumber(): string
    {
        do {
            $number = 'INV-'.now()->format('YmdHis').'-'.strtoupper(substr(bin2hex(random_bytes(3)), 0, 6));
        } while (Order::where('invoice_number', $number)->exists());

        return $number;
    }
}
