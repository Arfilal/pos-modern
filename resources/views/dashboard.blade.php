<x-app-layout>
    <x-slot name="title">Dashboard Analitik</x-slot>
    <x-slot name="subtitle">Ringkasan penjualan, profit, dan kesehatan stok gudang</x-slot>

    @php($rp = fn($v) => 'Rp '.number_format((float) $v, 0, ',', '.'))

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pendapatan Hari Ini</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $rp($todayRevenue) }}</p>
            <p class="mt-1 text-xs text-slate-500">Transaksi lunas hari ini</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wide text-slate-500">Pendapatan Bulan Ini</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-900">{{ $rp($monthRevenue) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ $monthTransactions }} transaksi lunas</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wide text-emerald-600">Keuntungan Bersih (Bulan Ini)</p>
            <p class="mt-2 text-2xl font-extrabold text-emerald-700">{{ $rp($monthProfit) }}</p>
            <p class="mt-1 text-xs text-slate-500">Setelah harga modal produk</p>
        </div>
        <div class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <p class="text-xs font-semibold uppercase tracking-wide text-amber-600">Stok Menipis</p>
            <p class="mt-2 text-2xl font-extrabold text-amber-700">{{ $lowStockProducts->count() }} produk</p>
            <p class="mt-1 text-xs text-slate-500">Stok ≤ batas minimum</p>
        </div>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-3">
        <section class="xl:col-span-2 rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <h2 class="font-bold text-slate-900">Tren Pendapatan vs Keuntungan (6 Bulan)</h2>
            <div class="mt-4 h-72"><canvas id="trendChart"></canvas></div>
        </section>
        <section class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <h2 class="font-bold text-slate-900">5 Produk Terlaris</h2>
            <div class="mt-4 h-60"><canvas id="topChart"></canvas></div>
            <ul class="mt-4 space-y-2 text-sm">
                @forelse($topProducts as $row)
                    <li class="flex justify-between"><span class="truncate">{{ $row->product->name ?? '-' }}</span><span class="font-semibold">{{ $row->total_qty }} terjual</span></li>
                @empty
                    <li class="text-slate-500">Belum ada penjualan.</li>
                @endforelse
            </ul>
        </section>
    </div>

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Peringatan Stok Menipis</h2>
                <a href="{{ route('warehouse.restock') }}" class="text-sm text-brand-700 hover:underline">Restock →</a>
            </div>
            <ul class="mt-4 divide-y divide-slate-100 text-sm">
                @forelse($lowStockProducts as $p)
                    <li class="py-3 flex items-center justify-between gap-3">
                        <span><span class="font-medium">{{ $p->name }}</span> <span class="text-slate-400">({{ $p->sku }})</span><br><span class="text-xs text-slate-500">{{ $p->category->name ?? '-' }}</span></span>
                        <span class="px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">Stok {{ $p->stock }} / min {{ $p->min_stock_alert }}</span>
                    </li>
                @empty
                    <li class="py-4 text-slate-500">Semua stok aman. 🎉</li>
                @endforelse
            </ul>
        </section>

        <section class="rounded-2xl bg-white p-5 shadow-sm border border-slate-200">
            <div class="flex items-center justify-between">
                <h2 class="font-bold text-slate-900">Transaksi Terakhir</h2>
                <a href="{{ route('orders.index') }}" class="text-sm text-brand-700 hover:underline">Lihat semua →</a>
            </div>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-sm">
                    <thead><tr class="text-left text-slate-500 border-b"><th class="py-2 pr-3">Invoice</th><th class="py-2 pr-3">Total</th><th class="py-2 pr-3">Metode</th><th class="py-2">Status</th></tr></thead>
                    <tbody>
                        @forelse($recentOrders as $o)
                            <tr class="border-b border-slate-50">
                                <td class="py-2.5 pr-3 font-medium"><a class="hover:underline" href="{{ route('orders.show', $o) }}">{{ $o->invoice_number }}</a><br><span class="text-xs text-slate-400">{{ $o->created_at->format('d M Y H:i') }}</span></td>
                                <td class="py-2.5 pr-3">{{ $rp($o->total_amount) }}</td>
                                <td class="py-2.5 pr-3 uppercase text-xs">{{ $o->payment_method }}</td>
                                <td class="py-2.5"><span class="px-2 py-0.5 rounded-full text-xs font-semibold {{ $o->payment_status==='paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $o->payment_status }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="py-4 text-slate-500">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    @push('scripts')
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        const rp = v => 'Rp ' + Number(v).toLocaleString('id-ID');
        new Chart(document.getElementById('trendChart'), {
            type: 'bar',
            data: {
                labels: @json($labels),
                datasets: [
                    { label: 'Pendapatan', data: @json($revenues), backgroundColor: 'rgba(29,92,245,.75)', borderRadius: 6, yAxisID: 'y' },
                    { label: 'Keuntungan', data: @json($profits), backgroundColor: 'rgba(16,185,129,.75)', borderRadius: 6, yAxisID: 'y' },
                ]
            },
            options: {
                responsive: true, maintainAspectRatio: false,
                scales: { y: { ticks: { callback: v => rp(v) } } },
                plugins: { tooltip: { callbacks: { label: c => ' ' + c.dataset.label + ': ' + rp(c.parsed.y) } } }
            }
        });
        new Chart(document.getElementById('topChart'), {
            type: 'doughnut',
            data: {
                labels: @json($topProducts->map(fn($r) => $r->product->name ?? '-')->values()),
                datasets: [{ data: @json($topProducts->pluck('total_qty')->values()), backgroundColor: ['#1d5cf5','#10b981','#f59e0b','#ec4899','#8b5cf6'] }]
            },
            options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
        });
    });
    </script>
    @endpush
</x-app-layout>
