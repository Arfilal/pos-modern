<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $todayRevenue = (float) Order::where('payment_status', 'paid')
            ->whereDate('created_at', Carbon::today())->sum('total_amount');
        $monthRevenue = (float) Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_amount');
        $monthProfit = (float) Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])
            ->sum('total_profit');
        $monthTransactions = Order::where('payment_status', 'paid')
            ->whereBetween('created_at', [Carbon::now()->startOfMonth(), Carbon::now()->endOfMonth()])->count();
        $lowStockProducts = Product::with('category')
            ->whereColumn('stock', '<=', 'min_stock_alert')->orderBy('stock')->get();
        $recentOrders = Order::with(['items.product', 'cashier', 'user'])->latest()->take(10)->get();

        // Tren 6 bulan: pendapatan vs keuntungan
        $labels = [];
        $revenues = [];
        $profits = [];
        for ($i = 5; $i >= 0; $i--) {
            $start = Carbon::now()->subMonths($i)->startOfMonth();
            $end = $start->copy()->endOfMonth();
            $labels[] = $start->translatedFormat('M Y');
            $revenues[] = (float) Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$start, $end])->sum('total_amount');
            $profits[] = (float) Order::where('payment_status', 'paid')
                ->whereBetween('created_at', [$start, $end])->sum('total_profit');
        }

        $topProducts = OrderItem::query()
            ->select('product_id', DB::raw('SUM(quantity) as total_qty'))
            ->whereIn('order_id', Order::where('payment_status', 'paid')->select('id'))
            ->groupBy('product_id')->orderByDesc('total_qty')->take(5)
            ->with('product')->get();

        return view('dashboard', compact(
            'todayRevenue', 'monthRevenue', 'monthProfit', 'monthTransactions',
            'lowStockProducts', 'recentOrders', 'labels', 'revenues', 'profits', 'topProducts'
        ));
    }
}
