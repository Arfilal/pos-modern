<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Services\OrderService;
use App\Services\XenditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected XenditService $xendit,
    ) {}

    public function index(Request $request): View
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->when($request->category_id, fn ($q) => $q->where('category_id', $request->category_id))
            ->when($request->search, fn ($q) => $q->where('name', 'like', "%{$request->search}%"))
            ->orderBy('name')->get();

        return view('catalog.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function checkout(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:cash,xendit'],
        ]);

        $order = $this->orderService->createOrder(
            $data['items'],
            $data['payment_method'],
            $request->user()->id,
            null
        );

        if ($data['payment_method'] === 'cash') {
            // Pembayaran tunai diselesaikan di kasir; tandai lunas & potong stok.
            $this->orderService->markAsPaid($order, $request->user()->id);

            return redirect()->route('orders.mine')->with('success', 'Pesanan tunai berhasil dibuat.');
        }

        $invoice = $this->xendit->createInvoice($order);
        $order->update([
            'xendit_invoice_id' => $invoice['invoice_id'],
            'xendit_invoice_url' => $invoice['invoice_url'],
        ]);

        return redirect($invoice['invoice_url']);
    }

    /** Simulasi callback PAID dari Xendit (hanya saat mode mock). */
    public function mockComplete(string $invoiceNumber): RedirectResponse
    {
        $order = Order::where('invoice_number', $invoiceNumber)->firstOrFail();
        $this->orderService->markAsPaid($order, auth()->id());

        return redirect()->route('orders.mine')->with('success', 'Pembayaran simulasi berhasil (PAID). Stok telah dipotong.');
    }

    /** Halaman pembayaran simulasi (hanya dipakai saat XENDIT_SECRET_KEY kosong). */
    public function mockPay(string $invoiceNumber): View
    {
        $order = Order::with('items.product')
            ->where('invoice_number', $invoiceNumber)->firstOrFail();

        return view('pay.mock', ['order' => $order]);
    }
}
