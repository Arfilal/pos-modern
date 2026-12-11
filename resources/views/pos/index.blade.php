<x-app-layout>
    <x-slot name="title">Layar Kasir (POS)</x-slot>
    <x-slot name="subtitle">Klik produk untuk menambah ke keranjang · stok otomatis berkurang saat lunas</x-slot>

    <div x-data="posApp()" class="grid gap-4 lg:grid-cols-3 items-start">
        {{-- Kiri: katalog --}}
        <section class="lg:col-span-2 rounded-2xl bg-white border border-slate-200 shadow-sm p-4">
            <div class="flex flex-wrap gap-2">
                <input x-model="search" placeholder="🔍 Cari produk / SKU…" class="flex-1 min-w-48 rounded-xl border-slate-300 text-sm">
                <div class="flex flex-wrap gap-1.5">
                    <button @click="categoryId=''" :class="!categoryId ? 'bg-brand-600 text-white' : 'bg-slate-100'" class="px-3 py-2 rounded-lg text-xs font-semibold">Semua</button>
                    @foreach($categories as $c)
                        <button @click="categoryId='{{ $c->id }}'" :class="categoryId=='{{ $c->id }}' ? 'bg-brand-600 text-white' : 'bg-slate-100'" class="px-3 py-2 rounded-lg text-xs font-semibold">{{ $c->name }}</button>
                    @endforeach
                </div>
            </div>

            <div class="mt-4 grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-4 gap-3">
                <template x-for="p in filtered" :key="p.id">
                    <button @click="add(p)" class="text-left rounded-xl border border-slate-200 p-3 hover:border-brand-500 hover:shadow-sm transition bg-white">
                        <template x-if="p.image"><img :src="p.image" class="w-full h-20 object-cover rounded-lg mb-2" alt=""></template>
                        <p class="font-semibold text-sm leading-snug" x-text="p.name"></p>
                        <p class="text-[11px] text-slate-400 font-mono" x-text="p.sku"></p>
                        <p class="mt-1 text-brand-700 font-bold text-sm" x-text="rp(p.sell_price)"></p>
                        <p class="text-[11px]" :class="p.stock <= p.min_stock_alert ? 'text-amber-600 font-semibold' : 'text-slate-400'">Stok: <span x-text="p.stock"></span></p>
                    </button>
                </template>
                <p x-show="filtered.length===0" class="col-span-full text-center text-slate-500 py-10 text-sm">Tidak ada produk yang cocok / stok habis.</p>
            </div>
        </section>

        {{-- Kanan: keranjang --}}
        <section class="rounded-2xl bg-white border border-slate-200 shadow-sm p-4 lg:sticky lg:top-20">
            <h2 class="font-bold text-slate-900">Keranjang Transaksi</h2>

            <div class="mt-3 space-y-2 max-h-72 overflow-y-auto pr-1">
                <template x-for="(item, idx) in cart" :key="item.product_id">
                    <div class="flex items-center gap-2 rounded-lg bg-slate-50 px-3 py-2 text-sm">
                        <div class="flex-1 min-w-0">
                            <p class="font-medium truncate" x-text="item.name"></p>
                            <p class="text-xs text-slate-500"><span x-text="rp(item.sell_price)"></span> × <span x-text="item.quantity"></span></p>
                        </div>
                        <div class="flex items-center gap-1">
                            <button type="button" @click="changeQty(idx,-1)" class="w-7 h-7 rounded bg-white border border-slate-200 font-bold">−</button>
                            <span class="w-6 text-center font-semibold" x-text="item.quantity"></span>
                            <button type="button" @click="changeQty(idx,1)" class="w-7 h-7 rounded bg-white border border-slate-200 font-bold">+</button>
                        </div>
                        <span class="w-20 text-right font-semibold" x-text="rp(item.sell_price*item.quantity)"></span>
                        <button type="button" @click="remove(idx)" class="text-red-500 font-bold px-1">✕</button>
                    </div>
                </template>
                <p x-show="cart.length===0" class="text-center text-slate-400 text-sm py-8">Keranjang kosong — klik produk di sebelah kiri.</p>
            </div>

            <form method="POST" action="{{ route('pos.store') }}" class="mt-4">
                @csrf
                <template x-for="(item, idx) in cart" :key="'f'+item.product_id">
                    <span>
                        <input type="hidden" :name="`items[${idx}][product_id]`" :value="item.product_id">
                        <input type="hidden" :name="`items[${idx}][quantity]`" :value="item.quantity">
                    </span>
                </template>

                <div class="flex justify-between text-sm py-1"><span class="text-slate-500">Subtotal</span><span x-text="rp(total)"></span></div>
                <div class="flex justify-between font-extrabold text-lg border-t border-dashed border-slate-200 pt-2"><span>Total</span><span x-text="rp(total)"></span></div>

                <label class="mt-4 block text-sm font-medium">Metode Pembayaran</label>
                <div class="mt-1 grid grid-cols-2 gap-2">
                    <button type="button" @click="method='cash'" :class="method==='cash' ? 'border-brand-600 bg-brand-50 text-brand-700' : 'border-slate-300'" class="rounded-xl border py-3 text-sm font-bold">💵 Tunai</button>
                    <button type="button" @click="method='xendit'" :class="method==='xendit' ? 'border-brand-600 bg-brand-50 text-brand-700' : 'border-slate-300'" class="rounded-xl border py-3 text-sm font-bold">💳 Xendit</button>
                </div>
                <input type="hidden" name="payment_method" :value="method">

                <div x-show="method==='cash'" x-cloak class="mt-3">
                    <label class="text-sm font-medium">Uang Dibayar (Rp)</label>
                    <input type="number" min="0" name="paid_amount" x-model.number="paid" class="mt-1 w-full rounded-lg border-slate-300" placeholder="0">
                    <div class="mt-2 flex flex-wrap gap-1.5">
                        <template x-for="amt in quickAmounts" :key="amt">
                            <button type="button" @click="paid=amt" class="px-2.5 py-1 rounded-md bg-slate-100 text-xs font-semibold" x-text="rp(amt)"></button>
                        </template>
                        <button type="button" @click="paid=total" class="px-2.5 py-1 rounded-md bg-slate-900 text-white text-xs font-semibold">Uang Pas</button>
                    </div>
                    <p class="mt-2 text-sm">Kembalian: <span class="font-bold" :class="(paid-total)>=0 ? 'text-emerald-700' : 'text-red-600'" x-text="rp(Math.max(paid-total,0))"></span>
                        <span x-show="paid>0 && paid<total" class="text-red-500 text-xs">(kurang <span x-text="rp(total-paid)"></span>)</span></p>
                </div>
                <p x-show="method==='xendit'" x-cloak class="mt-3 text-xs text-slate-500">Invoice Xendit dibuat &amp; pelanggan diarahkan ke halaman pembayaran. Stok dipotong otomatis saat status PAID (webhook).</p>
                @if(!config('xendit.secret_key'))
                    <p class="mt-2 text-xs text-amber-700 bg-amber-50 border border-amber-200 rounded-lg px-3 py-2">Mode simulasi Xendit aktif (XENDIT_SECRET_KEY kosong di .env).</p>
                @endif

                <button :disabled="cart.length===0 || (method==='cash' && paid < total)"
                        class="mt-4 w-full py-3.5 rounded-xl bg-brand-600 text-white font-bold hover:bg-brand-700 disabled:opacity-40 disabled:cursor-not-allowed">
                    <span x-show="method==='cash'">Proses Transaksi Tunai</span>
                    <span x-show="method==='xendit'">Checkout via Xendit</span>
                </button>
                <button type="button" @click="clearCart()" class="mt-2 w-full py-2 rounded-xl border border-slate-300 text-sm font-semibold">Batalkan / Kosongkan</button>
            </form>
        </section>
    </div>

    @push('scripts')
    <script>
        function posApp() {
            return {
                products: @json($productsJson),
                search: '', categoryId: '', cart: [], method: 'cash', paid: 0,
                quickAmounts: [10000, 20000, 50000, 100000],
                get filtered() {
                    const q = this.search.toLowerCase();
                    return this.products.filter(p =>
                        (''+p.category_id === ''+this.categoryId || this.categoryId === '') &&
                        (!q || p.name.toLowerCase().includes(q) || p.sku.toLowerCase().includes(q)));
                },
                get total() { return this.cart.reduce((s, i) => s + i.sell_price * i.quantity, 0); },
                rp(v) { return 'Rp ' + Number(v).toLocaleString('id-ID'); },
                add(p) {
                    const found = this.cart.find(i => i.product_id === p.id);
                    if (found) { if (found.quantity < p.stock) found.quantity++; }
                    else this.cart.push({ product_id: p.id, name: p.name, sell_price: p.sell_price, quantity: 1, stock: p.stock });
                },
                changeQty(idx, d) {
                    const item = this.cart[idx];
                    item.quantity += d;
                    if (item.quantity <= 0) this.cart.splice(idx, 1);
                    if (item.quantity > item.stock) item.quantity = item.stock;
                },
                remove(idx) { this.cart.splice(idx, 1); },
                clearCart() { this.cart = []; this.paid = 0; },
            };
        }
    </script>
    @endpush
</x-app-layout>
