<x-app-layout>
    <x-slot name="title">Katalog Produk</x-slot>
    <x-slot name="subtitle">Self-order: pilih produk, masukkan ke keranjang, lalu checkout</x-slot>

    <div x-data="catalogApp()" class="grid gap-4 lg:grid-cols-3 items-start">
        <section class="lg:col-span-2">
            <form method="GET" class="flex flex-wrap gap-2 mb-4">
                <input name="search" value="{{ request('search') }}" placeholder="🔍 Cari produk…" class="flex-1 min-w-44 rounded-xl border-slate-300 text-sm">
                <select name="category_id" class="rounded-xl border-slate-300 text-sm" onchange="this.form.submit()">
                    <option value="">Semua Kategori</option>
                    @foreach($categories as $c)<option value="{{ $c->id }}" @selected(request('category_id')==$c->id)>{{ $c->name }}</option>@endforeach
                </select>
            </form>
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                @forelse($products as $p)
                    <article class="rounded-2xl bg-white border border-slate-200 p-3 shadow-sm">
                        @if($p->image)<img src="{{ asset('storage/'.$p->image) }}" class="w-full h-28 object-cover rounded-xl" alt="">@else<div class="grid place-items-center w-full h-28 rounded-xl bg-brand-50 text-brand-700 text-3xl font-extrabold">{{ strtoupper(substr($p->name,0,1)) }}</div>@endif
                        <p class="mt-2 text-xs text-slate-400">{{ $p->category->name ?? '-' }}</p>
                        <h3 class="font-semibold text-sm leading-snug">{{ $p->name }}</h3>
                        <p class="mt-1 font-bold text-brand-700">Rp {{ number_format((float)$p->sell_price,0,',','.') }}</p>
                        <p class="text-xs text-slate-500">Stok tersedia: {{ $p->stock }}</p>
                        <button type="button" @click="add({{ $p->id }}, '{{ addslashes($p->name) }}', {{ (float) $p->sell_price }}, {{ $p->stock }})"
                                class="mt-2 w-full py-2 rounded-lg bg-brand-600 text-white text-sm font-semibold hover:bg-brand-700">+ Keranjang</button>
                    </article>
                @empty
                    <p class="col-span-full text-center text-slate-500 py-16">Tidak ada produk tersedia.</p>
                @endforelse
            </div>
        </section>

        <section class="rounded-2xl bg-white border border-slate-200 shadow-sm p-4 lg:sticky lg:top-20">
            <h2 class="font-bold text-slate-900">Keranjang Belanja</h2>
            <form method="POST" action="{{ route('catalog.checkout') }}">
                @csrf
                <div class="mt-3 space-y-2">
                    <template x-for="(item, idx) in cart" :key="item.product_id">
                        <div class="flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                            <span class="flex-1 min-w-0"><span class="block font-medium truncate" x-text="item.name"></span><span class="text-xs text-slate-500" x-text="rp(item.sell_price)+' × '+item.quantity"></span></span>
                            <button type="button" @click="changeQty(idx,-1)" class="w-7 h-7 rounded bg-white border border-slate-200 font-bold">−</button>
                            <span class="w-6 text-center font-semibold" x-text="item.quantity"></span>
                            <button type="button" @click="changeQty(idx,1)" class="w-7 h-7 rounded bg-white border border-slate-200 font-bold">+</button>
                            <input type="hidden" :name="`items[${idx}][product_id]`" :value="item.product_id">
                            <input type="hidden" :name="`items[${idx}][quantity]`" :value="item.quantity">
                        </div>
                    </template>
                    <p x-show="cart.length===0" class="text-center text-slate-400 text-sm py-6">Keranjang kosong.</p>
                </div>
                <div class="flex justify-between font-extrabold text-lg border-t border-dashed border-slate-200 mt-3 pt-3"><span>Total</span><span x-text="rp(total)"></span></div>
                <label class="mt-3 block text-sm font-medium">Metode Pembayaran</label>
                <select name="payment_method" x-model="method" class="mt-1 w-full rounded-lg border-slate-300 text-sm">
                    <option value="cash">Tunai (bayar di kasir)</option>
                    <option value="xendit">Non-Tunai — Xendit (QRIS / VA / Kartu)</option>
                </select>
                @if(!config('xendit.secret_key'))
                    <p class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">Mode simulasi Xendit aktif (XENDIT_SECRET_KEY kosong).</p>
                @endif
                <button :disabled="cart.length===0" class="mt-4 w-full py-3 rounded-xl bg-brand-600 text-white font-bold hover:bg-brand-700 disabled:opacity-40">Checkout</button>
            </form>
        </section>
    </div>

    @push('scripts')
    <script>
        function catalogApp() {
            return {
                cart: JSON.parse(localStorage.getItem('pos-cart') || '[]'),
                method: 'cash',
                get total() { return this.cart.reduce((s,i)=>s+i.sell_price*i.quantity,0); },
                rp(v){ return 'Rp '+Number(v).toLocaleString('id-ID'); },
                save(){ localStorage.setItem('pos-cart', JSON.stringify(this.cart)); },
                add(id,name,price,stock){
                    const f=this.cart.find(i=>i.product_id===id);
                    if(f){ if(f.quantity<stock) f.quantity++; } else this.cart.push({product_id:id,name,sell_price:price,quantity:1,stock});
                    this.save();
                },
                changeQty(idx,d){
                    const it=this.cart[idx]; it.quantity+=d;
                    if(it.quantity<=0) this.cart.splice(idx,1);
                    if(it.quantity>it.stock) it.quantity=it.stock;
                    this.save();
                },
            };
        }
    </script>
    @endpush
</x-app-layout>
