<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Kasir / POS</h2>
    </x-slot>

    <div class="py-4" x-data="posApp()" x-init="init()">
        <div class="mx-auto max-w-7xl px-3 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                <div class="lg:col-span-2 space-y-3">
                    <div class="rounded bg-white p-4 shadow">
                        <div class="flex gap-2">
                            <input x-model="query" @input.debounce.300ms="search()" @keydown.enter.prevent="handleEnter()" type="text" placeholder="Cari produk / scan barcode..." class="flex-1 rounded border-gray-300 text-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" autofocus />
                            <button @click="toggleCamera()" class="rounded bg-gray-700 px-4 py-2 text-white hover:bg-gray-800" x-text="cameraOn ? 'Tutup Kamera' : 'Scan Kamera'"></button>
                        </div>
                        <div id="reader" class="mt-3" x-show="cameraOn"></div>

                        <div class="mt-3 grid grid-cols-2 gap-2 sm:grid-cols-3">
                            <template x-for="p in products" :key="p.id">
                                <button @click="addProduct(p)" class="rounded border border-gray-200 p-3 text-left hover:bg-indigo-50">
                                    <div class="font-medium text-sm" x-text="p.nama_produk"></div>
                                    <div class="text-xs text-gray-500" x-text="p.kode_barcode || ''"></div>
                                    <div class="mt-1 flex items-center justify-between">
                                        <span class="text-indigo-600 font-semibold text-sm" x-text="formatRp(p.harga_jual)"></span>
                                        <span class="text-xs text-gray-500" x-text="'Stok: ' + p.stok"></span>
                                    </div>
                                </button>
                            </template>
                        </div>
                        <p x-show="products.length === 0 && query !== ''" class="mt-3 text-sm text-gray-500">Produk tidak ditemukan.</p>
                    </div>
                </div>

                <div class="space-y-3">
                    <div class="rounded bg-white p-4 shadow">
                        <h3 class="mb-3 font-semibold text-lg">Keranjang</h3>
                        <div class="space-y-2 max-h-80 overflow-y-auto">
                            <template x-for="(item, idx) in cart" :key="item.id">
                                <div class="flex items-center justify-between gap-2 rounded border p-2">
                                    <div class="flex-1">
                                        <div class="text-sm font-medium" x-text="item.nama"></div>
                                        <div class="text-xs text-gray-500" x-text="formatRp(item.harga) + ' x ' + item.qty"></div>
                                    </div>
                                    <div class="flex items-center gap-1">
                                        <button @click="dec(idx)" class="h-8 w-8 rounded bg-gray-200 text-lg leading-none hover:bg-gray-300">-</button>
                                        <span class="w-8 text-center" x-text="item.qty"></span>
                                        <button @click="inc(idx)" class="h-8 w-8 rounded bg-gray-200 text-lg leading-none hover:bg-gray-300">+</button>
                                        <button @click="remove(idx)" class="ms-1 text-red-600 hover:text-red-800">x</button>
                                    </div>
                                </div>
                            </template>
                            <p x-show="cart.length === 0" class="text-sm text-gray-500">Keranjang kosong.</p>
                        </div>

                        <div class="mt-4 border-t pt-3 space-y-2">
                            <div class="flex justify-between text-lg font-bold">
                                <span>Total</span>
                                <span x-text="formatRp(total())"></span>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700">Uang Bayar</label>
                                <input x-model.number="bayar" type="number" min="0" step="1" class="mt-1 w-full rounded border-gray-300 text-lg shadow-sm focus:border-indigo-500 focus:ring-indigo-500" />
                            </div>
                            <div class="flex justify-between text-lg">
                                <span>Kembalian</span>
                                <span x-text="formatRp(kembalian())"></span>
                            </div>
                            <button @click="checkout()" :disabled="cart.length === 0 || processing" class="w-full rounded bg-green-600 py-3 text-lg font-bold text-white hover:bg-green-700 disabled:opacity-50">
                                <span x-text="processing ? 'Memproses...' : 'Bayar & Cetak Struk'"></span>
                            </button>
                            <p x-show="error" class="text-sm text-red-600" x-text="error"></p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <script>
        function posApp() {
            return {
                query: '',
                products: [],
                cart: [],
                bayar: 0,
                processing: false,
                error: '',
                cameraOn: false,
                html5QrCode: null,
                init() { this.search(); },
                formatRp(n) { return 'Rp ' + Number(n || 0).toLocaleString('id-ID'); },
                async search() {
                    const url = '{{ route('pos.search') }}' + '?q=' + encodeURIComponent(this.query);
                    const res = await fetch(url);
                    this.products = await res.json();
                },
                async handleEnter() {
                    await this.search();
                    const q = this.query.trim();
                    const exact = this.products.find(p => p.kode_barcode && p.kode_barcode === q);
                    if (exact) {
                        this.addProduct(exact);
                        this.query = '';
                        this.products = [];
                        this.search();
                    }
                },
                addProduct(p) {
                    if (p.stok <= 0) { alert('Stok habis'); return; }
                    const existing = this.cart.find(i => i.id === p.id);
                    if (existing) {
                        if (existing.qty < p.stok) existing.qty++;
                        else alert('Stok tidak cukup');
                    } else {
                        this.cart.push({ id: p.id, nama: p.nama_produk, harga: parseFloat(p.harga_jual), qty: 1, stok: p.stok });
                    }
                },
                inc(idx) { if (this.cart[idx].qty < this.cart[idx].stok) this.cart[idx].qty++; },
                dec(idx) { if (this.cart[idx].qty > 1) this.cart[idx].qty--; else this.cart.splice(idx, 1); },
                remove(idx) { this.cart.splice(idx, 1); },
                total() { return this.cart.reduce((s, i) => s + i.harga * i.qty, 0); },
                kembalian() { const k = this.bayar - this.total(); return k > 0 ? k : 0; },
                async checkout() {
                    this.processing = true; this.error = '';
                    const items = this.cart.map(i => ({ product_id: i.id, qty: i.qty }));
                    try {
                        const res = await fetch('{{ route('pos.store') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify({ items, bayar: this.bayar }),
                        });
                        const data = await res.json();
                        if (!res.ok) { this.error = data.message || 'Gagal menyimpan transaksi.'; this.processing = false; return; }
                        window.location.href = data.redirect;
                    } catch (e) {
                        this.error = 'Terjadi kesalahan jaringan.';
                        this.processing = false;
                    }
                },
                toggleCamera() {
                    this.cameraOn = !this.cameraOn;
                    if (this.cameraOn) { this.$nextTick(() => this.startCamera()); }
                    else { this.stopCamera(); }
                },
                startCamera() {
                    if (!window.Html5Qrcode) { alert('Library scanner tidak termuat'); this.cameraOn = false; return; }
                    this.html5QrCode = new Html5Qrcode('reader');
                    this.html5QrCode.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 250, height: 250 } },
                        (decodedText) => { this.query = decodedText; this.handleEnter(); },
                        () => {}
                    ).catch(err => { alert('Kamera tidak dapat diakses: ' + err); this.cameraOn = false; });
                },
                stopCamera() {
                    if (this.html5QrCode) {
                        this.html5QrCode.stop().then(() => this.html5QrCode.clear()).catch(() => {});
                        this.html5QrCode = null;
                    }
                },
            };
        }
    </script>
</x-app-layout>
