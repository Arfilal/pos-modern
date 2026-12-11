<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductReturn;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReturnController extends Controller
{
    public function index(Request $request): View
    {
        $returns = ProductReturn::with(['order', 'product', 'user'])
            ->when($request->status, fn ($q) => $q->where('status', $request->status))
            ->latest()->paginate(15)->withQueryString();

        return view('returns.index', ['returns' => $returns]);
    }

    public function create(Request $request): View
    {
        $order = null;
        if ($invoice = $request->query('invoice')) {
            $order = Order::with(['items.product', 'user'])
                ->where('invoice_number', $invoice)->first();
        }

        return view('returns.create', ['order' => $order]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'invoice_number' => ['required', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $order = Order::where('invoice_number', $data['invoice_number'])->firstOrFail();
        abort_unless($order->payment_status === 'paid', 422, 'Hanya transaksi lunas (paid) yang dapat diretur.');

        DB::transaction(function () use ($data, $request, $order) {
            foreach ($data['items'] as $line) {
                $item = $order->items()->where('product_id', $line['product_id'])->first();
                abort_unless($item && $line['quantity'] <= $item->quantity, 422, 'Jumlah retur melebihi item pada invoice.');

                ProductReturn::create([
                    'order_id' => $order->id,
                    'product_id' => $line['product_id'],
                    'user_id' => $request->user()->id,
                    'quantity' => $line['quantity'],
                    'reason' => $request->input('reason', 'Pengajuan retur'),
                    'condition' => $request->input('condition', 'layak_jual'),
                    'status' => 'pending',
                ]);
            }
        });

        $target = $request->user()->isPembeli() ? 'orders.mine' : 'returns.thanks';

        return redirect()->route($target)
            ->with('success', 'Pengajuan retur terkirim dan menunggu persetujuan admin.');
    }

    public function approve(ProductReturn $return): RedirectResponse
    {
        DB::transaction(function () use ($return) {
            $return = ProductReturn::lockForUpdate()->findOrFail($return->id);
            if ($return->status !== 'pending') {
                return;
            }
            $return->update(['status' => 'approved']);

            if ($return->condition === 'layak_jual') {
                $product = Product::lockForUpdate()->findOrFail($return->product_id);
                $product->increment('stock', $return->quantity);
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => auth()->id(),
                    'type' => 'return',
                    'quantity' => $return->quantity,
                    'note' => 'Retur disetujui (layak jual) #'.$return->id,
                ]);
            }
        });

        return redirect()->back()->with('success', 'Retur disetujui.');
    }

    public function reject(ProductReturn $return): RedirectResponse
    {
        if ($return->status === 'pending') {
            $return->update(['status' => 'rejected']);
        }

        return redirect()->back()->with('success', 'Retur ditolak.');
    }
}
