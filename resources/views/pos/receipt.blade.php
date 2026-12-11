<x-app-layout>
    <x-slot name="title">Struk Transaksi</x-slot>
    <x-slot name="subtitle">{{ $order->invoice_number }}</x-slot>

    <div class="no-print flex flex-wrap gap-3 justify-center mb-6">
        <button onclick="window.print()" class="px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">🖨️ Cetak Struk (80mm)</button>
        <a href="{{ route('pos.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold">Transaksi Baru</a>
        <a href="{{ route('orders.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 bg-white text-sm font-semibold">Riwayat</a>
    </div>

    <div id="receipt-print" class="receipt-thermal bg-white border border-slate-200 rounded-lg p-4 shadow-sm">
        <p style="text-align:center;font-weight:bold;font-size:15px;margin:0">POS MODERN</p>
        <p style="text-align:center;margin:2px 0 8px">Jl. Contoh No. 10 · Jakarta<br>Telp. 0812-0000-0000</p>
        <p style="border-top:1px dashed #000;margin:0"></p>
        <p style="margin:6px 0">
            No: {{ $order->invoice_number }}<br>
            Tanggal: {{ $order->created_at->format('d/m/Y H:i') }}<br>
            Kasir: {{ $order->cashier->name ?? '-' }}<br>
            Pembeli: {{ $order->user->name ?? 'Umum' }}<br>
            Metode: {{ strtoupper($order->payment_method) }} · {{ strtoupper($order->payment_status) }}
        </p>
        <p style="border-top:1px dashed #000;margin:0"></p>
        @foreach($order->items as $item)
            <p style="margin:6px 0 0">
                {{ $item->product->name ?? 'Produk' }}<br>
                {{ $item->quantity }} × Rp {{ number_format((float)$item->sell_price,0,',','.') }}
                <span style="float:right">Rp {{ number_format((float)$item->subtotal,0,',','.') }}</span>
            </p>
        @endforeach
        <p style="border-top:1px dashed #000;margin:6px 0"></p>
        <p style="margin:0;font-weight:bold">TOTAL<span style="float:right">Rp {{ number_format((float)$order->total_amount,0,',','.') }}</span></p>
        <p style="text-align:center;margin:10px 0 0">— Terima kasih —<br>Barang yang sudah dibeli<br>tidak dapat dikembalikan*</p>
        <p style="text-align:center;font-size:10px;color:#555;margin:4px 0 0">*kecuali retur disetujui admin</p>
    </div>
</x-app-layout>
