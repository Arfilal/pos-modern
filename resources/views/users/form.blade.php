<x-app-layout>
    <x-slot name="title">{{ $user->exists ? 'Edit Pengguna' : 'Pengguna Baru' }}</x-slot>

    <form method="POST" action="{{ $user->exists ? route('users.update', $user) : route('users.store') }}" class="max-w-xl rounded-2xl bg-white border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        @if($user->exists) @method('PUT') @endif
        <div><label class="text-sm font-medium">Nama *</label><input name="name" required value="{{ old('name', $user->name) }}" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div><label class="text-sm font-medium">Email *</label><input type="email" name="email" required value="{{ old('email', $user->email) }}" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div><label class="text-sm font-medium">Telepon</label><input name="phone" value="{{ old('phone', $user->phone) }}" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div>
            <label class="text-sm font-medium">Role *</label>
            <select name="role" class="mt-1 w-full rounded-lg border-slate-300">
                @foreach(['admin','kasir','pembeli'] as $r)<option value="{{ $r }}" @selected(old('role', $user->role ?? 'pembeli') === $r)>{{ ucfirst($r) }}</option>@endforeach
            </select>
        </div>
        <div><label class="text-sm font-medium">{{ $user->exists ? 'Password Baru (kosongkan jika tetap)' : 'Password *' }}</label><input type="password" name="password" {{ $user->exists ? '' : 'required' }} class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div><label class="text-sm font-medium">Konfirmasi Password</label><input type="password" name="password_confirmation" class="mt-1 w-full rounded-lg border-slate-300"></div>
        <div class="flex gap-3">
            <button class="px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Simpan</button>
            <a href="{{ route('users.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
</x-app-layout>
