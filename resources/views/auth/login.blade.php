<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-slate-900">Selamat datang kembali</h2>
        <p class="mt-1 text-sm text-slate-500">Masuk untuk mengakses kasir &amp; manajemen gudang.</p>
    </div>

    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500"
                   placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div x-data="{ show: false }">
            <label for="password" class="text-sm font-medium text-slate-700">Password</label>
            <div class="relative mt-1.5">
                <input id="password" :type="show ? 'text' : 'password'" name="password" required autocomplete="current-password"
                       class="block w-full rounded-xl border-slate-300 px-3.5 py-2.5 pr-16 text-sm focus:border-brand-500 focus:ring-brand-500"
                       placeholder="••••••••">
                <button type="button" @click="show = !show"
                        class="absolute inset-y-0 right-0 px-3.5 text-xs font-semibold text-brand-700 hover:text-brand-800"
                        x-text="show ? 'Sembunyikan' : 'Lihat'"></button>
            </div>
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div class="flex items-center justify-between pt-1">
            <label for="remember_me" class="inline-flex items-center gap-2 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="rounded border-slate-300 text-brand-600 focus:ring-brand-500" name="remember">
                Ingat saya
            </label>
            @if (Route::has('password.request'))
                <a class="text-sm font-medium text-brand-700 hover:underline" href="{{ route('password.request') }}">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 text-white text-sm font-bold hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition">
            Masuk
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-semibold text-brand-700 hover:underline">Daftar sebagai pembeli</a>
    </p>
</x-guest-layout>
