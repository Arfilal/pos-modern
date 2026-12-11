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
    <body class="font-sans antialiased bg-gradient-to-b from-slate-100 to-brand-50 text-slate-800">
        <main class="min-h-screen flex items-center justify-center p-6">
            <div class="w-full max-w-md">
                <a href="/" class="flex items-center justify-center gap-3 mb-6">
                    <x-application-logo class="w-11 h-11 text-lg" />
                    <span class="leading-tight">
                        <span class="block font-extrabold text-slate-900 text-lg">POS Modern</span>
                        <span class="block text-xs text-slate-500">Point of Sale &amp; Manajemen Gudang</span>
                    </span>
                </a>

                <div class="rounded-3xl bg-white shadow-xl shadow-slate-200 border border-slate-200 px-7 py-8 sm:px-9">
                    {{ $slot }}
                </div>

                <p class="mt-5 text-center text-xs text-slate-400">© {{ date('Y') }} POS Modern — Laravel · Tailwind CSS · Alpine.js · Chart.js · Xendit</p>
            </div>
        </main>
    </body>
</html>
