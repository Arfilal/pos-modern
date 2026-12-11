<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name') }} — POS Modern</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="font-sans antialiased bg-slate-100 text-slate-800" x-data="{ sidebarOpen: false }">
    <div class="flex min-h-screen">
        {{-- Overlay mobile --}}
        <div x-show="sidebarOpen" x-cloak @click="sidebarOpen=false" class="fixed inset-0 bg-black/50 z-30 lg:hidden"></div>

        {{-- Sidebar --}}
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
               class="fixed lg:sticky top-0 z-40 h-screen w-64 shrink-0 -translate-x-full lg:translate-x-0 transition-transform bg-slate-900 text-slate-200 flex flex-col">
            <div class="px-5 py-5 border-b border-white/10">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="grid place-items-center w-10 h-10 rounded-xl bg-brand-600 text-white font-extrabold">PM</span>
                    <span>
                        <span class="block font-bold text-white leading-tight">POS Modern</span>
                        <span class="block text-xs text-slate-400">Kasir &amp; Gudang</span>
                    </span>
                </a>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-1 text-sm">
                @php($role = auth()->user()->role)
                @php($link = fn($r, $label, $icon) => '<a href="'.route($r).'" class="flex items-center gap-3 px-3 py-2.5 rounded-lg hover:bg-white/10 '.
                    (request()->routeIs(str_replace('.index','*',$r)) ? 'bg-brand-600 text-white font-semibold' : '').'"><span>'. $icon .'</span>'. $label .'</a>')

                @if($role === 'admin')
                    {!! $link('admin.dashboard', 'Dashboard Analitik', '📊') !!}
                    {!! $link('products.index', 'Master Produk', '📦') !!}
                    {!! $link('categories.index', 'Kategori', '🏷️') !!}
                    {!! $link('pos.index', 'Layar Kasir (POS)', '🧾') !!}
                    {!! $link('orders.index', 'Riwayat Transaksi', '🗂️') !!}
                    {!! $link('warehouse.restock', 'Barang Masuk', '⬇️') !!}
                    {!! $link('warehouse.opname', 'Stok Opname', '🔍') !!}
                    {!! $link('warehouse.movements', 'Mutasi Stok', '↔️') !!}
                    {!! $link('returns.index', 'Persetujuan Retur', '↩️') !!}
                    {!! $link('users.index', 'Manajemen Pengguna', '👥') !!}
                @elseif($role === 'kasir')
                    {!! $link('pos.index', 'Layar Kasir (POS)', '🧾') !!}
                    {!! $link('orders.index', 'Riwayat Transaksi', '🗂️') !!}
                    {!! $link('warehouse.restock', 'Barang Masuk', '⬇️') !!}
                    {!! $link('warehouse.opname', 'Stok Opname', '🔍') !!}
                    {!! $link('returns.create', 'Input Pengajuan Retur', '↩️') !!}
                @else
                    {!! $link('catalog.index', 'Katalog Produk', '🛍️') !!}
                    {!! $link('orders.mine', 'Pesanan Saya', '🧾') !!}
                    {!! $link('returns.request', 'Ajukan Retur', '↩️') !!}
                @endif
            </nav>

            <div class="p-4 border-t border-white/10">
                <div class="flex items-center gap-3">
                    <span class="grid place-items-center w-9 h-9 rounded-full bg-brand-600 text-white text-sm font-bold">{{ strtoupper(substr(auth()->user()->name,0,1)) }}</span>
                    <div class="min-w-0">
                        <p class="truncate text-sm font-semibold text-white">{{ auth()->user()->name }}</p>
                        <p class="text-xs uppercase tracking-wide text-slate-400">{{ auth()->user()->role }}</p>
                    </div>
                </div>
                <form method="POST" action="{{ route('logout') }}" class="mt-3">
                    @csrf
                    <button class="w-full text-left text-sm px-3 py-2 rounded-lg hover:bg-white/10">Keluar</button>
                </form>
            </div>
        </aside>

        {{-- Konten --}}
        <div class="flex-1 min-w-0 flex flex-col">
            <header class="sticky top-0 z-20 bg-white/90 backdrop-blur border-b border-slate-200">
                <div class="flex items-center gap-3 px-4 sm:px-6 py-3">
                    <button @click="sidebarOpen=true" class="lg:hidden p-2 rounded-lg hover:bg-slate-100" aria-label="Buka menu">☰</button>
                    <div class="min-w-0 flex-1">
                        <h1 class="font-bold text-slate-900 truncate">{{ $title ?? 'Dashboard' }}</h1>
                        @isset($subtitle)<p class="text-xs text-slate-500 truncate">{{ $subtitle }}</p>@endisset
                    </div>
                    <a href="{{ route('profile.edit') }}" class="text-sm text-brand-700 hover:underline hidden sm:block">Profil</a>
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6">
                @if(session('success'))
                    <div class="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 text-emerald-800 px-4 py-3 text-sm">{{ session('success') }}</div>
                @endif
                @if($errors->any())
                    <div class="mb-4 rounded-xl border border-red-200 bg-red-50 text-red-800 px-4 py-3 text-sm">
                        <ul class="list-disc pl-5">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul>
                    </div>
                @endif

                {{ $slot }}
            </main>

            <footer class="px-6 py-4 text-xs text-slate-400 border-t border-slate-200 bg-white">
                POS Modern — Laravel · Tailwind CSS · Alpine.js · Chart.js · Xendit
            </footer>
        </div>
    </div>
    @stack('scripts')
</body>
</html>
