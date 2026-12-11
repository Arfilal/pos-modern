<x-app-layout>
    <x-slot name="title">{{ $category->exists ? 'Edit Kategori' : 'Kategori Baru' }}</x-slot>
    <form method="POST" action="{{ $category->exists ? route('categories.update', $category) : route('categories.store') }}" class="max-w-lg rounded-2xl bg-white border border-slate-200 p-6 shadow-sm space-y-4">
        @csrf
        @if($category->exists) @method('PUT') @endif
        <div>
            <label class="text-sm font-medium">Nama Kategori</label>
            <input name="name" value="{{ old('name', $category->name) }}" required class="mt-1 w-full rounded-lg border-slate-300" placeholder="mis. Minuman">
            <p class="mt-1 text-xs text-slate-500">Slug dibuat otomatis dari nama.</p>
        </div>
        <div class="flex gap-3">
            <button class="px-5 py-2.5 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">Simpan</button>
            <a href="{{ route('categories.index') }}" class="px-5 py-2.5 rounded-lg border border-slate-300 text-sm font-semibold">Batal</a>
        </div>
    </form>
</x-app-layout>
