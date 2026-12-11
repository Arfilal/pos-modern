<x-app-layout>
    <x-slot name="title">Pesanan Saya</x-slot>

    @if($orders->isEmpty())
        <div class="rounded-2xl bg-white border border-slate-200 p-10 text-center">
            <p class="text-slate-500">Belum ada pesanan.</p>
            <a href="{{ route('catalog.index') }}" class="mt-4 inline-block px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold">Belanja Sekarang</a>
        </div>
    @else
        <div class="space-y-3">
            @foreach($orders as $o)
                <article class="rounded-2xl bg-white border border-slate-200 p-4 shadow-sm">
                    <div class="flex flex-wrap items-center gap-3 justify-between">
                        <div>
                            <a href="{{ route('orders.show', $o) }}" class="font-bold text-brand-700 hover:underline">{{ $o->invoice_number }}</a>
                            <p class="text-xs text-slate-500">{{ $o->created_at->format('d M Y H:i') }} · {{ strtoupper($o->payment_method) }}</p>
                        </div>
                        <div class="flex items-center gap-3">
                            <span class="font-bold">Rp {{ number_format((float)$o->total_amount,0,',','.') }}</span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $o->payment_status==='paid' ? 'bg-emerald-100 text-emerald-800' : 'bg-amber-100 text-amber-800' }}">{{ $o->payment_status }}</span>
                            @if($o->payment_status==='pending' && $o->xendit_invoice_url)<a href="{{ $o->xendit_invoice_url }}" class="px-3 py-1.5 rounded-lg bg-brand-600 text-white text-xs font-bold">Bayar Sekarang</a>@endif
                            @if($o->payment_status==='paid')<a href="{{ route('returns.request', ['invoice' => $o->invoice_number]) }}" class="text-sm text-brand-700 hover:underline">Retur</a>@endif
                        </div>
                    </div>
                    <p class="mt-2 text-sm text-slate-600">{{ $o->items->map(fn($i) => ($i->product->name ?? 'Produk').' × '.$i->quantity)->join(', ') }}</p>
                </article>
            @endforeach
            <div>{{ $orders->links() }}</div>
        </div>
    @endif
</x-app-layout>
