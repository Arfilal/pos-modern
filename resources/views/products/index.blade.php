<x-app-layout>
    <x-slot name="title">Master Produk</x-slot>
    <x-slot name="subtitle">Kelola katalog, harga modal/jual, dan stok</x-slot>

    <div class="flex flex-wrap items-center gap-3 mb-4">
        <form method="GET" class="flex flex-wrap gap-2 flex-1">
            <input name="search" value="{{ request('search') }}" placeholder="Cari nama / SKU…" class="rounded-lg border-slate-300 text-sm w-64">
            <select name="category_id" class="rounded-lg border-slate-300 text-sm">
                <option value="">Semua Kategori</option>
                @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id') == $c->id)>{{ $c->name }}</option>@endforeach
            </select>
            <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
        </form>
        <a href="{{ route('products.create') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">+ Produk Baru</a>
    </div>

    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[820px]">
            <thead class="bg-slate-50 text-slate-500">
                <tr><th class="text-left px-4 py-3">Produk</th><th class="text-left px-4 py-3">Kategori</th><th class="text-left px-4 py-3">SKU</th><th class="text-right px-4 py-3">Modal</th><th class="text-right px-4 py-3">Jual</th><th class="text-right px-4 py-3">Stok</th><th class="px-4 py-3 text-right">Aksi</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($products as $p)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="w-10 h-10 rounded-lg object-cover" alt="">@else<span class="grid place-items-center w-10 h-10 rounded-lg bg-brand-50 text-brand-700 font-bold">{{ strtoupper(substr($p->name,0,1)) }}</span>@endif
                                <span class="font-medium">{{ $p->name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-slate-600">{{ $p->category->name ?? '-' }}</td>
                        <td class="px-4 py-3 font-mono text-xs">{{ $p->sku }}</td>
                        <td class="px-4 py-3 text-right">Rp {{ number_format((float)$p->buy_price,0,',','.') }}</td>
                        <td class="px-4 py-3 text-right font-medium">Rp {{ number_format((float)$p->sell_price,0,',','.') }}</td>
                        <td class="px-4 py-3 text-right">
                            @if($p->isLowStock())<span class="px-2 py-0.5 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">{{ $p->stock }} (min {{ $p->min_stock_alert }})</span>@else {{ $p->stock }} @endif
                        </td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a class="text-brand-700 hover:underline" href="{{ route('products.edit', $p) }}">Edit</a>
                            <form class="inline" method="POST" action="{{ route('products.destroy', $p) }}" onsubmit="return confirm('Hapus produk ini?')">
                                @csrf @method('DELETE')<button class="ml-3 text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Tidak ada produk.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="px-4 py-3">{{ $products->links() }}</div>
    </section>
</x-app-layout>
