<x-app-layout>
    <x-slot name="title">Barang Masuk (Restock)</x-slot>
    <x-slot name="subtitle">Tambah stok produk — otomatis tercatat di mutasi stok (type: in)</x-slot>

    <form method="POST" action="{{ route('warehouse.restock.store') }}" class="max-w-xl rounded-2xl bg-white border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        <div>
            <label class="text-sm font-medium">Produk</label>
            <select name="product_id" required class="mt-1 w-full rounded-lg border-slate-300" x-data="{ } ">
                <option value="">— Pilih produk —</option>
                @foreach($products as $p)<option value="{{ $p->id }}">[{{ $p->sku }}] {{ $p->name }} — stok saat ini: {{ $p->stock }}</option>@endforeach
            </select>
        </div>
        <div>
            <label class="text-sm font-medium">Jumlah Masuk</label>
            <input type="number" name="quantity" min="1" required class="mt-1 w-full rounded-lg border-slate-300">
        </div>
        <div>
            <label class="text-sm font-medium">Keterangan (opsional)</label>
            <input name="note" class="mt-1 w-full rounded-lg border-slate-300" placeholder="mis. Restock dari supplier ABC">
        </div>
        <button class="px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Tambah Stok</button>
    </form>
</x-app-layout>
