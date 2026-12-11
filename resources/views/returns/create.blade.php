<x-app-layout>
    <x-slot name="title">Pengajuan Retur Barang</x-slot>
    <x-slot name="subtitle">Cari transaksi berdasarkan nomor invoice, pilih barang, jumlah, dan alasan</x-slot>

    <form method="GET" action="{{ auth()->user()->isPembeli() ? route('returns.request') : route('returns.create') }}" class="max-w-xl flex gap-2 mb-4">
        <input name="invoice" value="{{ request('invoice') }}" placeholder="Nomor invoice, mis. INV-2026…" class="flex-1 rounded-lg border-slate-300 text-sm">
        <button class="px-4 py-2 rounded-lg bg-slate-900 text-white text-sm font-semibold">Cari Transaksi</button>
    </form>

    @if(request('invoice') && ! $order)
        <div class="max-w-xl mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">Invoice tidak ditemukan.</div>
    @endif

    @if($order)
        <form method="POST" action="{{ auth()->user()->isPembeli() ? route('buyer.returns.store') : route('returns.store') }}" class="max-w-2xl rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
            @csrf
            <input type="hidden" name="invoice_number" value="{{ $order->invoice_number }}">
            <p class="text-sm text-slate-600">Invoice <strong>{{ $order->invoice_number }}</strong> · Status: <strong>{{ $order->payment_status }}</strong> · Pembeli: {{ $order->user->name ?? 'Umum' }}</p>

            <div class="mt-4 space-y-2">
                @foreach($order->items as $item)
                    <label class="flex items-center gap-3 rounded-lg bg-slate-50 px-3 py-2.5 text-sm">
                        <input type="checkbox" name="items[]" value="{{ $item->product_id }}" onchange="document.getElementById('qty-{{ $item->product_id }}').disabled=!this.checked">
                        <span class="flex-1">{{ $item->product->name ?? '-' }} <span class="text-slate-400 text-xs">(dibeli {{ $item->quantity }})</span></span>
                        <input id="qty-{{ $item->product_id }}" type="number" min="1" max="{{ $item->quantity }}" disabled
                               name="items_qty_{{ $item->product_id }}" class="w-20 rounded-lg border-slate-300 text-sm" placeholder="Qty retur">
                    </label>
                @endforeach
            </div>

            <div class="mt-4 grid gap-4 sm:grid-cols-2">
                <div>
                    <label class="text-sm font-medium">Alasan Retur</label>
                    <input name="reason" required class="mt-1 w-full rounded-lg border-slate-300 text-sm" placeholder="mis. Produk cacat / salah kirim">
                </div>
                <div>
                    <label class="text-sm font-medium">Kondisi Barang</label>
                    <select name="condition" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                        <option value="layak_jual">Layak Jual</option>
                        <option value="rusak">Rusak</option>
                    </select>
                </div>
            </div>

            <p class="mt-3 text-xs text-slate-500">Catatan: pengajuan ini menunggu persetujuan admin. Jika disetujui &amp; kondisi layak jual, stok otomatis kembali.</p>
            <button class="mt-4 px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Kirim Pengajuan Retur</button>
        </form>

        @push('scripts')
        <script>
            // Ubah format items_qty_* menjadi items[][quantity] saat submit
            document.querySelector('form[method=POST]').addEventListener('submit', function (e) {
                const form = e.target;
                form.querySelectorAll('input[type=checkbox][name="items[]"]:checked').forEach(cb => {
                    const qty = document.getElementById('qty-' + cb.value);
                    const hidden = document.createElement('input');
                    hidden.type = 'hidden';
                    hidden.name = 'items[][quantity]';
                    hidden.value = qty.value || 1;
                    form.appendChild(hidden);
                    cb.name = 'items[][product_id]';
                });
            });
        </script>
        @endpush
    @else
        <p class="text-sm text-slate-500">Masukkan nomor invoice di atas untuk memuat item transaksi.</p>
    @endif
</x-app-layout>
