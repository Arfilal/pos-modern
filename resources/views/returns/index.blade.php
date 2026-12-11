<x-app-layout>
    <x-slot name="title">Persetujuan Retur (Admin)</x-slot>

    <form method="GET" class="mb-4 flex gap-2">
        <select name="status" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Status</option>
            @foreach(['pending','approved','rejected'] as $s)<option @selected(request('status')===$s)>{{ $s }}</option>@endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[860px]">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th class="text-left px-4 py-3">Tanggal</th><th class="text-left px-4 py-3">Invoice</th><th class="text-left px-4 py-3">Produk</th><th class="text-right px-4 py-3">Qty</th><th class="text-left px-4 py-3">Alasan / Kondisi</th><th class="text-left px-4 py-3">Diajukan Oleh</th><th class="text-left px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($returns as $r)
                    <tr>
                        <td class="px-4 py-3 whitespace-nowrap">{{ $r->created_at->format('d M Y H:i') }}</td>
                        <td class="px-4 py-3"><a class="text-brand-700 hover:underline font-medium" href="{{ route('orders.show', $r->order) }}">{{ $r->order->invoice_number ?? '-' }}</a></td>
                        <td class="px-4 py-3 font-medium">{{ $r->product->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right">{{ $r->quantity }}</td>
                        <td class="px-4 py-3">{{ $r->reason }}<br><span class="text-xs px-1.5 py-0.5 rounded {{ $r->condition==='layak_jual' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">{{ $r->condition }}</span></td>
                        <td class="px-4 py-3">{{ $r->user->name ?? '-' }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-bold">{{ $r->status }}</td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if($r->status === 'pending')
                                <form method="POST" action="{{ route('returns.approve', $r) }}" class="inline">@csrf @method('PATCH')<button class="px-3 py-1.5 rounded-lg bg-emerald-600 text-white text-xs font-bold">Setujui</button></form>
                                <form method="POST" action="{{ route('returns.reject', $r) }}" class="inline ml-2">@csrf @method('PATCH')<button class="px-3 py-1.5 rounded-lg bg-red-600 text-white text-xs font-bold">Tolak</button></form>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-4 py-10 text-center text-slate-500">Belum ada pengajuan retur.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="px-4 py-3">{{ $returns->links() }}</div>
    </section>
</x-app-layout>
