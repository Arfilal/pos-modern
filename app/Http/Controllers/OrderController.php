<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\View\View;

class OrderController extends Controller
{
    /** Riwayat transaksi untuk admin & kasir. */
    public function index(Request $request): View
    {
        $orders = Order::with(['items.product', 'cashier', 'user'])
            ->when($request->search, fn ($q) => $q->where('invoice_number', 'like', "%{$request->search}%"))
            ->when($request->payment_status, fn ($q) => $q->where('payment_status', $request->payment_status))
            ->when($request->payment_method, fn ($q) => $q->where('payment_method', $request->payment_method))
            ->latest()->paginate(15)->withQueryString();

        return view('orders.index', ['orders' => $orders]);
    }

    public function show(Order $order): View
    {
        $order->load(['items.product', 'cashier', 'user', 'returns.product']);
        abort_unless(auth()->user()->isAdmin() || auth()->user()->isKasir()
            || $order->user_id === auth()->id(), 403);

        return view('orders.show', ['order' => $order]);
    }

    /** Pesanan pribadi pembeli. */
    public function mine(): View
    {
        $orders = Order::with(['items.product'])
            ->where('user_id', auth()->id())
            ->latest()->paginate(15);

        return view('orders.mine', ['orders' => $orders]);
    }
}
