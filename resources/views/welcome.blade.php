<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>POS Modern — Point of Sale &amp; Manajemen Gudang</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-slate-50 text-slate-800">
    <header class="max-w-6xl mx-auto flex items-center justify-between px-6 py-5">
        <div class="flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-xl bg-brand-600 text-white font-extrabold">PM</span>
            <span class="font-bold text-slate-900">POS Modern</span>
        </div>
        <nav class="flex gap-2">
            <a href="{{ route('login') }}" class="px-4 py-2 rounded-lg text-sm font-semibold hover:bg-slate-200">Masuk</a>
            <a href="{{ route('register') }}" class="px-4 py-2 rounded-lg text-sm font-semibold bg-brand-600 text-white hover:bg-brand-700">Daftar Pembeli</a>
        </nav>
    </header>

    <main class="max-w-6xl mx-auto px-6 pb-20">
        <section class="text-center py-16">
            <h1 class="text-4xl sm:text-5xl font-extrabold text-slate-900 leading-tight">Kasir cepat, gudang rapi,<br>bisnis terpantau real-time.</h1>
            <p class="mt-4 max-w-2xl mx-auto text-slate-600">Sistem Point of Sale dan manajemen gudang dengan dashboard analitik, stok opname, retur barang, dan pembayaran online Xendit — dibangun dengan Laravel, Tailwind CSS, Alpine.js, dan Chart.js.</p>
            <div class="mt-8 flex flex-wrap justify-center gap-3">
                <a href="{{ route('login') }}" class="px-6 py-3 rounded-xl bg-brand-600 text-white font-semibold hover:bg-brand-700">Masuk ke Aplikasi</a>
                <a href="{{ route('register') }}" class="px-6 py-3 rounded-xl bg-white border border-slate-300 font-semibold hover:bg-slate-100">Buat Akun Pembeli</a>
            </div>
        </section>

        <section class="grid gap-4 sm:grid-cols-3">
            @foreach([
                ['🧾', 'Layar Kasir Interaktif', 'Grid produk, pencarian real-time, kalkulator kembalian tunai, dan cetak struk thermal 80mm.'],
                ['📦', 'Manajemen Gudang', 'Restock, stok opname dengan penyesuaian otomatis, dan mutasi stok tercatat rapi.'],
                ['💳', 'Pembayaran Xendit', 'Checkout non-tunai via invoice Xendit dengan webhook otomatis — sandbox ready.'],
            ] as [$icon, $title, $desc])
                <article class="rounded-2xl bg-white border border-slate-200 p-6 shadow-sm">
                    <p class="text-3xl">{{ $icon }}</p>
                    <h2 class="mt-3 font-bold text-slate-900">{{ $title }}</h2>
                    <p class="mt-1 text-sm text-slate-600">{{ $desc }}</p>
                </article>
            @endforeach
        </section>

        <section class="mt-10 rounded-2xl bg-slate-900 text-slate-200 p-6 sm:p-8">
            <h2 class="font-bold text-white">Akun Demo (setelah seeding)</h2>
            <ul class="mt-3 grid gap-2 text-sm sm:grid-cols-3">
                <li><strong class="text-white">Admin:</strong> admin@pos.com / password</li>
                <li><strong class="text-white">Kasir:</strong> kasir@pos.com / password</li>
                <li><strong class="text-white">Pembeli:</strong> pembeli@pos.com / password</li>
            </ul>
        </section>
    </main>
</body>
</html>
