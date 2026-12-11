<x-app-layout>
    <x-slot name="title">Stok Opname</x-slot>
    <x-slot name="subtitle">Bandingkan stok sistem dengan stok fisik aktual — selisih otomatis menyesuaikan stok &amp; tercatat (type: opname)</x-slot>

    <form method="POST" action="{{ route('warehouse.opname.store') }}" class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        @csrf
        <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[640px]">
            <thead class="bg-slate-50 text-slate-500">
                <tr><th class="text-left px-4 py-3">Produk</th><th class="text-left px-4 py-3">SKU</th><th class="text-right px-4 py-3">Stok Sistem</th><th class="text-right px-4 py-3">Stok Fisik Aktual</th></tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($products as $p)
                    <tr>
                        <td class="px-4 py-2.5 font-medium">{{ $p->name }} <span class="text-slate-400 font-normal text-xs">({{ $p->category->name ?? '-' }})</span></td>
                        <td class="px-4 py-2.5 font-mono text-xs">{{ $p->sku }}</td>
                        <td class="px-4 py-2.5 text-right font-semibold">{{ $p->stock }}</td>
                        <td class="px-4 py-2.5 text-right">
                            <input type="number" min="0" required name="items[{{ $p->id }}][physical_stock]" value="{{ $p->stock }}" class="w-32 rounded-lg border-slate-300 text-right">
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="p-4 border-t border-slate-100 flex flex-wrap items-center gap-3">
            <input name="note" placeholder="Alasan opname (opsional)" class="flex-1 min-w-48 rounded-lg border-slate-300 text-sm">
            <button class="px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Simpan Hasil Opname</button>
        </div>
    </form>
</x-app-layout>
