<x-app-layout>
    <x-slot name="title">Mutasi Stok (Stock Movements)</x-slot>

    <form method="GET" class="mb-4 flex gap-2">
        <select name="type" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Tipe</option>
            @foreach(['in'=>'Barang Masuk','out'=>'Penjualan (Keluar)','opname'=>'Opname','return'=>'Retur'] as $v=>$l)
                <option value="{{ $v }}" @selected(request('type')===$v)>{{ $l }} ({{ $v }})</option>
            @endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[760px]">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th class="text-left px-4 py-3">Waktu</th><th class="text-left px-4 py-3">Produk</th><th class="text-left px-4 py-3">Tipe</th><th class="text-right px-4 py-3">Qty</th><th class="text-left px-4 py-3">Oleh</th><th class="text-left px-4 py-3">Catatan</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($movements as $m)
                    <tr>
                        <td class="px-4 py-2.5 whitespace-nowrap">{{ $m->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-2.5 font-medium">{{ $m->product->name ?? '-' }}<br><span class="text-xs text-slate-400 font-mono">{{ $m->product->sku ?? '' }}</span></td>
                        <td class="px-4 py-2.5"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $m->type==='in' ? 'bg-emerald-100 text-emerald-800' : ($m->type==='out' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">{{ $m->type }}</span></td>
                        <td class="px-4 py-2.5 text-right font-semibold">{{ $m->quantity > 0 ? '+'.$m->quantity : $m->quantity }}</td>
                        <td class="px-4 py-2.5">{{ $m->user->name ?? '-' }}</td>
                        <td class="px-4 py-2.5 text-slate-600">{{ $m->note ?? '-' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-slate-500">Belum ada mutasi.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="px-4 py-3">{{ $movements->links() }}</div>
    </section>
</x-app-layout>
