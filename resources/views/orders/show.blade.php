<x-app-layout>
    <x-slot name="title">Detail Transaksi {{ $order->invoice_number }}</x-slot>

    <div class="grid gap-4 lg:grid-cols-3 items-start">
        <section class="lg:col-span-2 rounded-2xl bg-white border border-slate-200 p-5 shadow-sm">
            <h2 class="font-bold">Item</h2>
            <table class="w-full text-sm mt-3">
                <thead><tr class="text-left text-slate-500 border-b"><th class="py-2">Produk</th><th class="py-2 text-right">Qty</th><th class="py-2 text-right">Harga Jual</th><th class="py-2 text-right">Subtotal</th></tr></thead>
                <tbody class="divide-y divide-slate-50">
                    @foreach($order->items as $item)
                        <tr><td class="py-2.5">{{ $item->product->name ?? '-' }}<br><span class="text-xs text-slate-400 font-mono">{{ $item->product->sku ?? '' }}</span></td>
                        <td class="py-2.5 text-right">{{ $item->quantity }}</td>
                        <td class="py-2.5 text-right">Rp {{ number_format((float)$item->sell_price,0,',','.') }}</td>
                        <td class="py-2.5 text-right font-medium">Rp {{ number_format((float)$item->subtotal,0,',','.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
            @if(auth()->user()->isKasir() || auth()->user()->isAdmin())
                <div class="mt-4 flex flex-wrap gap-3 no-print">
                    <a href="{{ route('pos.receipt', $order->invoice_number) }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold">Cetak Struk</a>
                    @if($order->payment_status==='paid')
                        <a href="{{ route('returns.create', ['invoice' => $order->invoice_number]) }}" class="px-4 py-2 rounded-lg border border-slate-300 text-sm font-semibold">Ajukan Retur</a>
                    @endif
                </div>
            @endif
        </section>

        <aside class="rounded-2xl bg-white border border-slate-200 p-5 shadow-sm text-sm space-y-2">
            <h2 class="font-bold">Ringkasan</h2>
            <p class="flex justify-between"><span class="text-slate-500">Invoice</span><span class="font-mono">{{ $order->invoice_number }}</span></p>
            <p class="flex justify-between"><span class="text-slate-500">Tanggal</span><span>{{ $order->created_at->format('d M Y H:i') }}</span></p>
            <p class="flex justify-between"><span class="text-slate-500">Pembeli</span><span>{{ $order->user->name ?? 'Umum' }}</span></p>
            <p class="flex justify-between"><span class="text-slate-500">Kasir</span><span>{{ $order->cashier->name ?? '-' }}</span></p>
            <p class="flex justify-between"><span class="text-slate-500">Metode</span><span class="uppercase font-semibold">{{ $order->payment_method }}</span></p>
            <p class="flex justify-between"><span class="text-slate-500">Status</span><span class="uppercase font-semibold">{{ $order->payment_status }}</span></p>
            <p class="flex justify-between text-base font-bold border-t border-dashed pt-2"><span>Total</span><span>Rp {{ number_format((float)$order->total_amount,0,',','.') }}</span></p>
            @if(auth()->user()->isAdmin())<p class="flex justify-between text-emerald-700"><span>Profit</span><span>Rp {{ number_format((float)$order->total_profit,0,',','.') }}</span></p>@endif
            @if($order->xendit_invoice_url)<p class="pt-2"><a class="text-brand-700 hover:underline break-all" href="{{ $order->xendit_invoice_url }}">Link pembayaran Xendit</a></p>@endif
            @if($order->returns->count())
                <div class="border-t border-dashed pt-3"><p class="font-semibold mb-1">Retur</p>
                    @foreach($order->returns as $r)<p class="text-xs">{{ $r->product->name ?? '' }} × {{ $r->quantity }} — {{ $r->status }} ({{ $r->condition }})</p>@endforeach
                </div>
            @endif
        </aside>
    </div>
</x-app-layout>
