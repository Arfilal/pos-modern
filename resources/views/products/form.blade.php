<x-app-layout>
    <x-slot name="title">{{ $product->exists ? 'Edit Produk' : 'Produk Baru' }}</x-slot>

    <form method="POST" enctype="multipart/form-data" action="{{ $product->exists ? route('products.update', $product) : route('products.store') }}" class="max-w-3xl rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
        @csrf
        @if($product->exists) @method('PUT') @endif
        <div class="grid gap-4 sm:grid-cols-2">
            <div class="sm:col-span-2">
                <label class="text-sm font-medium">Nama Produk *</label>
                <input name="name" required value="{{ old('name', $product->name) }}" class="mt-1 w-full rounded-lg border-slate-300" placeholder="Nama produk">
            </div>
            <div>
                <label class="text-sm font-medium">Kategori *</label>
                <select name="category_id" required class="mt-1 w-full rounded-lg border-slate-300">
                    <option value="">— Pilih —</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $product->category_id) == $c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </div>
            <div>
                <label class="text-sm font-medium">SKU</label>
                <input name="sku" value="{{ old('sku', $product->sku) }}" class="mt-1 w-full rounded-lg border-slate-300 font-mono text-sm" placeholder="Kosongkan = otomatis (PRD-YYYY-XXXXXXXX)">
            </div>
            <div>
                <label class="text-sm font-medium">Harga Modal (Rp) *</label>
                <input type="number" min="0" step="any" name="buy_price" required value="{{ old('buy_price', $product->buy_price) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Harga Jual (Rp) *</label>
                <input type="number" min="0" step="any" name="sell_price" required value="{{ old('sell_price', $product->sell_price) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Stok Awal *</label>
                <input type="number" min="0" name="stock" required value="{{ old('stock', $product->stock ?? 0) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div>
                <label class="text-sm font-medium">Batas Stok Minimum (peringatan)</label>
                <input type="number" min="0" name="min_stock_alert" value="{{ old('min_stock_alert', $product->min_stock_alert ?? 5) }}" class="mt-1 w-full rounded-lg border-slate-300">
            </div>
            <div class="sm:col-span-2">
                <label class="text-sm font-medium">Foto Produk</label>
                <input type="file" name="image" accept="image/*" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                @if($product->image)<img src="{{ asset('storage/'.$product->image) }}" class="mt-3 w-24 h-24 rounded-lg object-cover" alt="">@endif
            </div>
        </div>
        <div class="mt-6 flex gap-3">
            <button class="px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Simpan Produk</button>
            <a href="{{ route('products.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
</x-app-layout>
