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

class PosController extends Controller
{
    public function __construct(
        protected OrderService $orderService,
        protected XenditService $xendit,
    ) {}

    public function index(): View
    {
        $products = Product::with('category')->where('stock', '>', 0)->orderBy('name')->get();

        return view('pos.index', [
            'products' => $products,
            'productsJson' => $products->map(fn ($p) => [
                'id' => $p->id,
                'name' => $p->name,
                'sku' => $p->sku,
                'sell_price' => (float) $p->sell_price,
                'stock' => $p->stock,
                'min_stock_alert' => $p->min_stock_alert,
                'category_id' => $p->category_id,
                'image' => $p->image ? asset('storage/'.$p->image) : null,
            ])->values(),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
            'payment_method' => ['required', 'in:cash,xendit'],
            'paid_amount' => ['nullable', 'numeric', 'min:0'],
        ]);

        $order = $this->orderService->createOrder(
            $data['items'],
            $data['payment_method'],
            null,
            $request->user()->id
        );

        if ($data['payment_method'] === 'cash') {
            $this->orderService->markAsPaid($order, $request->user()->id);

            return redirect()->route('pos.receipt', $order->fresh()->invoice_number)
                ->with('success', 'Transaksi tunai berhasil.');
        }

        $invoice = $this->xendit->createInvoice($order);
        $order->update([
            'xendit_invoice_id' => $invoice['invoice_id'],
            'xendit_invoice_url' => $invoice['invoice_url'],
        ]);

        return redirect($invoice['invoice_url']);
    }

    public function receipt(string $invoiceNumber): View
    {
        $order = Order::with(['items.product', 'cashier', 'user'])
            ->where('invoice_number', $invoiceNumber)->firstOrFail();

        return view('pos.receipt', ['order' => $order]);
    }
}
