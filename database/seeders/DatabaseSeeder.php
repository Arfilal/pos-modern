<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Random\Randomizer;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function () {
            // --- Pengguna demo ---
            $admin = User::updateOrCreate(['email' => 'admin@pos.com'], [
                'name' => 'Admin POS', 'password' => Hash::make('password'),
                'role' => 'admin', 'phone' => '081200000001',
            ]);
            $kasir = User::updateOrCreate(['email' => 'kasir@pos.com'], [
                'name' => 'Kasir POS', 'password' => Hash::make('password'),
                'role' => 'kasir', 'phone' => '081200000002',
            ]);
            $pembeli = User::updateOrCreate(['email' => 'pembeli@pos.com'], [
                'name' => 'Pembeli Demo', 'password' => Hash::make('password'),
                'role' => 'pembeli', 'phone' => '081200000003',
            ]);

            // --- Kategori ---
            $categories = collect(['Makanan', 'Minuman', 'Elektronik', 'Aksesoris'])
                ->mapWithKeys(fn ($name) => [$name => Category::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    ['name' => $name]
                )]);

            // --- Produk: [kategori, nama, buy, sell, stock, min] ---
            $rows = [
                ['Makanan', 'Nasi Goreng Spesial', 15000, 25000, 40, 10],
                ['Makanan', 'Mie Goreng Pedas', 12000, 20000, 35, 10],
                ['Makanan', 'Ayam Geprek Sambal', 18000, 28000, 4, 10],
                ['Minuman', 'Es Teh Manis', 3000, 8000, 120, 20],
                ['Minuman', 'Kopi Susu Gula Aren', 8000, 15000, 60, 15],
                ['Minuman', 'Jus Alpukat', 10000, 18000, 3, 15],
                ['Elektronik', 'Earphone Bluetooth', 45000, 85000, 25, 5],
                ['Elektronik', 'Power Bank 10000mAh', 120000, 199000, 18, 5],
                ['Elektronik', 'Lampu LED Meja', 35000, 65000, 30, 5],
                ['Aksesoris', 'Tas Selempang Kanvas', 55000, 99000, 2, 5],
                ['Aksesoris', 'Topi Baseball Polos', 25000, 45000, 45, 10],
                ['Makanan', 'Roti Bakar Cokelat', 9000, 16000, 50, 10],
            ];

            $products = collect($rows)->map(function ($r, $i) use ($categories, $admin) {
                $product = Product::updateOrCreate(
                    ['sku' => 'PRD-'.date('Y').'-'.str_pad((string) ($i + 1), 4, '0', STR_PAD_LEFT)],
                    [
                        'category_id' => $categories[$r[0]]->id,
                        'name' => $r[1], 'buy_price' => $r[2], 'sell_price' => $r[3],
                        'stock' => $r[4], 'min_stock_alert' => $r[5],
                    ]
                );
                StockMovement::firstOrCreate(
                    ['product_id' => $product->id, 'type' => 'in', 'note' => 'Stok awal (seeder)'],
                    ['user_id' => $admin->id, 'quantity' => $r[4]]
                );

                return $product;
            });

            // --- Transaksi dummy 6 bulan terakhir (agar grafik dashboard hidup) ---
            if (Order::count() === 0) {
                $rng = new Randomizer;
                for ($m = 5; $m >= 0; $m--) {
                    $monthStart = Carbon::now()->subMonths($m)->startOfMonth();
                    $daysInMonth = $monthStart->daysInMonth;
                    $txCount = $m === 0 ? 18 : $rng->getInt(22, 38);

                    for ($t = 0; $t < $txCount; $t++) {
                        $date = $monthStart->copy()->addDays($rng->getInt(0, $daysInMonth - 1))
                            ->setTime($rng->getInt(8, 20), $rng->getInt(0, 59));
                        if ($date->isFuture()) {
                            $date = Carbon::now()->subMinutes($rng->getInt(10, 600));
                        }

                        $itemCount = $rng->getInt(1, 4);
                        $picked = $products->random($itemCount);
                        $total = 0;
                        $profit = 0;
                        $itemsData = [];

                        foreach ($picked as $p) {
                            $qty = $rng->getInt(1, 3);
                            $subtotal = (float) $p->sell_price * $qty;
                            $total += $subtotal;
                            $profit += ((float) $p->sell_price - (float) $p->buy_price) * $qty;
                            $itemsData[] = ['product' => $p, 'qty' => $qty, 'subtotal' => $subtotal];
                        }

                        $order = Order::create([
                            'invoice_number' => 'INV-'.$date->format('YmdHis').'-'.strtoupper(Str::random(6)),
                            'user_id' => $rng->getInt(1, 3) === 1 ? $pembeli->id : null,
                            'cashier_id' => $kasir->id,
                            'total_amount' => $total,
                            'total_profit' => $profit,
                            'payment_method' => $rng->getInt(1, 4) === 1 ? 'xendit' : 'cash',
                            'payment_status' => 'paid',
                            'created_at' => $date,
                            'updated_at' => $date,
                        ]);

                        foreach ($itemsData as $d) {
                            OrderItem::create([
                                'order_id' => $order->id,
                                'product_id' => $d['product']->id,
                                'quantity' => $d['qty'],
                                'buy_price' => $d['product']->buy_price,
                                'sell_price' => $d['product']->sell_price,
                                'subtotal' => $d['subtotal'],
                                'created_at' => $date,
                                'updated_at' => $date,
                            ]);
                            StockMovement::create([
                                'product_id' => $d['product']->id,
                                'user_id' => $kasir->id,
                                'type' => 'out',
                                'quantity' => -$d['qty'],
                                'note' => 'Penjualan '.$order->invoice_number,
                                'created_at' => $date,
                                'updated_at' => $date,
                            ]);
                        }
                    }
                }
            }
        });
    }
}
