<x-app-layout>
    <x-slot name="title">Kategori Produk</x-slot>
    <div class="flex justify-end mb-4"><a href="{{ route('categories.create') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">+ Kategori Baru</a></div>
    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="text-left px-5 py-3">Nama</th><th class="text-left px-5 py-3">Slug</th><th class="text-left px-5 py-3">Jumlah Produk</th><th class="px-5 py-3 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @forelse($categories as $c)
                    <tr>
                        <td class="px-5 py-3 font-medium">{{ $c->name }}</td>
                        <td class="px-5 py-3 text-slate-500">{{ $c->slug }}</td>
                        <td class="px-5 py-3">{{ $c->products_count }}</td>
                        <td class="px-5 py-3 text-right whitespace-nowrap">
                            <a class="text-brand-700 hover:underline" href="{{ route('categories.edit', $c) }}">Edit</a>
                            <form class="inline" method="POST" action="{{ route('categories.destroy', $c) }}" onsubmit="return confirm('Hapus kategori ini? Produk di dalamnya ikut terhapus.')">
                                @csrf @method('DELETE')
                                <button class="ml-3 text-red-600 hover:underline">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-5 py-8 text-center text-slate-500">Belum ada kategori.</td></tr>
                @endforelse
            </tbody>
        </table>
    </section>
</x-app-layout>
