<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class WarehouseController extends Controller
{
    public function restock(): View
    {
        return view('warehouse.restock', ['products' => Product::with('category')->orderBy('name')->get()]);
    }

    public function storeRestock(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'quantity' => ['required', 'integer', 'min:1'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        DB::transaction(function () use ($data, $request) {
            $product = Product::lockForUpdate()->findOrFail($data['product_id']);
            $product->increment('stock', $data['quantity']);

            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => $request->user()->id,
                'type' => 'in',
                'quantity' => $data['quantity'],
                'note' => $data['note'] ?? 'Barang masuk / restock',
            ]);
        });

        return redirect()->back()->with('success', 'Stok berhasil ditambah (restock).');
    }

    public function opname(): View
    {
        return view('warehouse.opname', ['products' => Product::with('category')->orderBy('name')->get()]);
    }

    public function storeOpname(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'items' => ['required', 'array', 'min:1'],
            'items.*.physical_stock' => ['required', 'integer', 'min:0'],
            'note' => ['nullable', 'string', 'max:255'],
        ]);

        $changed = 0;

        DB::transaction(function () use ($data, $request, &$changed) {
            foreach ($data['items'] as $productId => $line) {
                $product = Product::lockForUpdate()->find($productId);
                if (! $product) {
                    continue;
                }
                $physical = (int) $line['physical_stock'];
                $systemStock = $product->stock;
                $diff = $physical - $systemStock;
                if ($diff === 0) {
                    continue;
                }
                $product->update(['stock' => $physical]);
                StockMovement::create([
                    'product_id' => $product->id,
                    'user_id' => $request->user()->id,
                    'type' => 'opname',
                    'quantity' => $diff,
                    'note' => ($data['note'] ?? 'Stok opname')." — sistem: {$systemStock}, fisik: {$physical}, selisih: {$diff}",
                ]);
                $changed++;
            }
        });

        return redirect()->back()->with('success', "Stok opname selesai. {$changed} produk disesuaikan.");
    }

    public function movements(Request $request): View
    {
        $movements = StockMovement::with(['product.category', 'user'])
            ->when($request->type, fn ($q) => $q->where('type', $request->type))
            ->latest()->paginate(20)->withQueryString();

        return view('warehouse.movements', ['movements' => $movements]);
    }
}
