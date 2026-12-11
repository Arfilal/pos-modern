<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pembayaran {{ $order->invoice_number }} — Simulasi Xendit</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 font-sans antialiased">
    <main class="min-h-screen grid place-items-center p-4">
        <section class="w-full max-w-md rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
            <p class="inline-block px-2.5 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-bold">SIMULASI XENDIT (MOCK)</p>
            <h1 class="mt-3 text-xl font-extrabold text-slate-900">Pembayaran Invoice</h1>
            <p class="text-sm text-slate-500">Halaman ini hanya tampil saat <code>XENDIT_SECRET_KEY</code> kosong. Di production, pelanggan diarahkan ke <span class="font-mono">checkout.xendit.co</span>.</p>

            <dl class="mt-4 space-y-2 text-sm">
                <div class="flex justify-between"><dt class="text-slate-500">Invoice</dt><dd class="font-mono font-semibold">{{ $order->invoice_number }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Total</dt><dd class="font-bold">Rp {{ number_format((float)$order->total_amount,0,',','.') }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Status</dt><dd class="font-semibold uppercase">{{ $order->payment_status }}</dd></div>
            </dl>

            <ul class="mt-3 text-sm text-slate-600 border-t border-dashed pt-3 space-y-1">
                @foreach($order->items as $item)
                    <li class="flex justify-between"><span>{{ $item->product->name ?? '-' }} × {{ $item->quantity }}</span><span>Rp {{ number_format((float)$item->subtotal,0,',','.') }}</span></li>
                @endforeach
            </ul>

            <form method="POST" action="{{ route('pay.mock.complete', $order->invoice_number) }}" class="mt-6 space-y-2">
                @csrf
                <button class="w-full py-3 rounded-xl bg-emerald-600 text-white font-bold hover:bg-emerald-700">Bayar Sekarang (Simulasi PAID)</button>
                <a href="{{ route('dashboard') }}" class="block text-center w-full py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">Batal / Nanti Saja</a>
            </form>
        </section>
    </main>
</body>
</html>
