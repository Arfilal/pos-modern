<x-guest-layout>
    <div class="mb-6">
        <h2 class="text-2xl font-extrabold text-slate-900">Buat akun pembeli</h2>
        <p class="mt-1 text-sm text-slate-500">Belanja lewat katalog self-order &amp; lacak pesananmu.</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="text-sm font-medium text-slate-700">Nama lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500"
                   placeholder="Nama kamu">
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <div>
            <label for="email" class="text-sm font-medium text-slate-700">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500"
                   placeholder="nama@email.com">
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div>
            <label for="phone" class="text-sm font-medium text-slate-700">Telepon <span class="text-slate-400 font-normal">(opsional)</span></label>
            <input id="phone" type="tel" name="phone" value="{{ old('phone') }}" autocomplete="tel"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500"
                   placeholder="08xxxxxxxxxx">
            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            <p class="mt-1.5 text-xs text-slate-400">Registrasi publik selalu sebagai <strong class="text-slate-500">Pembeli</strong>. Role admin/kasir dibuat oleh admin.</p>
        </div>

        <div>
            <label for="password" class="text-sm font-medium text-slate-700">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500"
                   placeholder="Minimal 8 karakter">
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <label for="password_confirmation" class="text-sm font-medium text-slate-700">Konfirmasi password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="mt-1.5 block w-full rounded-xl border-slate-300 px-3.5 py-2.5 text-sm focus:border-brand-500 focus:ring-brand-500"
                   placeholder="Ulangi password">
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-brand-600 text-white text-sm font-bold hover:bg-brand-700 focus:outline-none focus:ring-2 focus:ring-brand-500 focus:ring-offset-2 transition">
            Daftar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-500">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="font-semibold text-brand-700 hover:underline">Masuk</a>
    </p>
</x-guest-layout>
