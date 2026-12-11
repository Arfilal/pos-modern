<!DOCTYPE html>
<html lang="id">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php($authTitles = ['login' => 'Masuk', 'register' => 'Daftar', 'password.request' => 'Lupa Password', 'password.reset' => 'Reset Password'])
        <title>{{ config('app.name', 'POS Modern') }} — {{ $authTitles[request()->route()?->getName()] ?? 'Autentikasi' }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased bg-slate-100 text-slate-800">
        <div class="min-h-screen grid lg:grid-cols-2">
            {{-- Panel brand (desktop) --}}
            <aside class="hidden lg:flex relative flex-col justify-between overflow-hidden bg-slate-900 text-white p-10">
                <div class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-brand-600/30 blur-3xl"></div>
                <div class="pointer-events-none absolute -bottom-32 -right-16 w-96 h-96 rounded-full bg-emerald-500/20 blur-3xl"></div>

                <a href="/" class="relative flex items-center gap-3 w-fit">
                    <x-application-logo class="w-11 h-11 text-lg" />
                    <span>
                        <span class="block font-extrabold text-lg leading-tight">POS Modern</span>
                        <span class="block text-xs text-slate-400">Point of Sale &amp; Manajemen Gudang</span>
                    </span>
                </a>

                <div class="relative">
                    <h1 class="text-4xl font-extrabold leading-tight">Kasir cepat, gudang rapi,<br>bisnis terpantau real-time.</h1>
                    <p class="mt-4 text-slate-300 max-w-md">Dashboard analitik, layar kasir interaktif, stok opname, retur, dan pembayaran Xendit — dalam satu aplikasi.</p>
                    <ul class="mt-6 space-y-2.5 text-sm text-slate-200">
                        <li class="flex items-center gap-2.5"><span class="grid place-items-center w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">✓</span> POS split-screen dengan kalkulator kembalian &amp; struk thermal 80mm</li>
                        <li class="flex items-center gap-2.5"><span class="grid place-items-center w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">✓</span> Mutasi stok tercatat otomatis: restock, opname, penjualan, retur</li>
                        <li class="flex items-center gap-2.5"><span class="grid place-items-center w-5 h-5 rounded-full bg-emerald-500/20 text-emerald-300 text-xs font-bold">✓</span> Checkout Xendit dengan webhook — sandbox ready, mode simulasi lokal tersedia</li>
                    </ul>
                </div>

                <div class="relative rounded-2xl border border-white/10 bg-white/5 p-5">
                    <p class="text-sm font-bold">Akun demo</p>
                    <p class="text-xs text-slate-300 mt-1">Setelah seeding, semua akun memakai password <code class="bg-white/10 rounded px-1 py-0.5">password</code>:</p>
                    <ul class="mt-2.5 space-y-1 text-sm text-slate-200">
                        <li><strong class="text-white">Admin</strong> — admin@pos.com</li>
                        <li><strong class="text-white">Kasir</strong> — kasir@pos.com</li>
                        <li><strong class="text-white">Pembeli</strong> — pembeli@pos.com</li>
                    </ul>
                </div>
            </aside>

            {{-- Kolom form --}}
            <main class="flex items-center justify-center p-6 sm:p-10">
                <div class="w-full max-w-md">
                    <a href="/" class="flex lg:hidden items-center justify-center gap-3 mb-6">
                        <x-application-logo class="w-11 h-11 text-lg" />
                        <span class="font-extrabold text-slate-900 text-lg">POS Modern</span>
                    </a>

                    <div class="rounded-3xl bg-white shadow-xl shadow-slate-200 border border-slate-200 px-7 py-8 sm:px-9">
                        {{ $slot }}
                    </div>

                    <p class="mt-5 text-center text-xs text-slate-400">© {{ date('Y') }} POS Modern — Laravel · Tailwind CSS · Alpine.js · Chart.js · Xendit</p>
                </div>
            </main>
        </div>
    </body>
</html>
