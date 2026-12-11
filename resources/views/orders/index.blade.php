<x-app-layout>
    <x-slot name="title">Riwayat Transaksi</x-slot>

    <form method="GET" class="mb-4 flex flex-wrap gap-2">
        <input name="search" value="{{ request('search') }}" placeholder="Cari invoice…" class="rounded-lg border-slate-300 text-sm w-56">
        <select name="payment_status" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Status</option>
            @foreach(['pending','paid','expired','refunded'] as $s)<option @selected(request('payment_status')===$s)>{{ $s }}</option>@endforeach
        </select>
        <select name="payment_method" class="rounded-lg border-slate-300 text-sm">
            <option value="">Semua Metode</option>
            @foreach(['cash','xendit'] as $m)<option @selected(request('payment_method')===$m)>{{ $m }}</option>@endforeach
        </select>
        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Filter</button>
    </form>

    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[820px]">
            <thead class="bg-slate-50 text-slate-500"><tr>
                <th class="text-left px-4 py-3">Invoice</th><th class="text-left px-4 py-3">Pelanggan</th><th class="text-left px-4 py-3">Kasir</th><th class="text-right px-4 py-3">Total</th><th class="text-left px-4 py-3">Metode</th><th class="text-left px-4 py-3">Status</th><th class="px-4 py-3 text-right">Aksi</th>
            </tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($orders as $o)
                    <tr>
                        <td class="px-4 py-3"><a href="{{ route('orders.show', $o) }}" class="font-medium text-brand-700 hover:underline">{{ $o->invoice_number }}</a><br><span class="text-xs text-slate-400">{{ $o->created_at->format('d M Y H:i') }}</span></td>
                        <td class="px-4 py-3">{{ $o->user->name ?? 'Umum (kasir)' }}</td>
                        <td class="px-4 py-3">{{ $o->cashier->name ?? '-' }}</td>
                        <td class="px-4 py-3 text-right font-medium">Rp {{ number_format((float)$o->total_amount,0,',','.') }}</td>
                        <td class="px-4 py-3 uppercase text-xs font-semibold">{{ $o->payment_method }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $o->payment_status==='paid' ? 'bg-emerald-100 text-emerald-800' : ($o->payment_status==='expired' ? 'bg-red-100 text-red-800' : 'bg-amber-100 text-amber-800') }}">{{ $o->payment_status }}</span></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            @if($o->xendit_invoice_url && $o->payment_status==='pending')<a href="{{ $o->xendit_invoice_url }}" class="text-brand-700 hover:underline mr-3">Bayar</a>@endif
                            <a href="{{ route('pos.receipt', $o->invoice_number) }}" class="text-brand-700 hover:underline">Struk</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-slate-500">Belum ada transaksi.</td></tr>
                @endforelse
            </tbody>
        </table>
        </div>
        <div class="px-4 py-3">{{ $orders->links() }}</div>
    </section>
</x-app-layout>
