<x-app-layout>
    <x-slot name="title">Manajemen Pengguna</x-slot>
    <div class="flex justify-end mb-4"><a href="{{ route('users.create') }}" class="px-4 py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">+ Pengguna Baru</a></div>
    <section class="rounded-2xl bg-white border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
        <table class="w-full text-sm min-w-[680px]">
            <thead class="bg-slate-50 text-slate-500"><tr><th class="text-left px-4 py-3">Nama</th><th class="text-left px-4 py-3">Email</th><th class="text-left px-4 py-3">Telepon</th><th class="text-left px-4 py-3">Role</th><th class="px-4 py-3 text-right">Aksi</th></tr></thead>
            <tbody class="divide-y divide-slate-100">
                @foreach($users as $u)
                    <tr>
                        <td class="px-4 py-3 font-medium">{{ $u->name }}</td>
                        <td class="px-4 py-3">{{ $u->email }}</td>
                        <td class="px-4 py-3">{{ $u->phone ?? '-' }}</td>
                        <td class="px-4 py-3"><span class="px-2 py-0.5 rounded-full text-xs font-bold uppercase {{ $u->role==='admin' ? 'bg-red-100 text-red-800' : ($u->role==='kasir' ? 'bg-amber-100 text-amber-800' : 'bg-brand-50 text-brand-700') }}">{{ $u->role }}</span></td>
                        <td class="px-4 py-3 text-right whitespace-nowrap">
                            <a class="text-brand-700 hover:underline" href="{{ route('users.edit', $u) }}">Edit</a>
                            @if($u->id !== auth()->id())
                            <form class="inline" method="POST" action="{{ route('users.destroy', $u) }}" onsubmit="return confirm('Hapus pengguna ini?')">@csrf @method('DELETE')<button class="ml-3 text-red-600 hover:underline">Hapus</button></form>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        </div>
        <div class="px-4 py-3">{{ $users->links() }}</div>
    </section>
</x-app-layout>
