<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Kasir</h2>
            <p class="mt-1 text-sm text-gray-500">Pilih produk untuk ditambahkan ke keranjang.</p>
        </div>
    </x-slot>

    <div
        x-data="{
            products: @js($products->map(fn ($product) => [
                'id' => $product->id,
                'name' => $product->name,
                'sku' => $product->sku,
                'category' => $product->category,
                'price' => (float) $product->selling_price,
            ])->values()),
            categories: @js($categories),
            search: '',
            selectedCategory: 'Semua',
            cart: [],
            get filteredProducts() {
                const query = this.search.trim().toLowerCase();

                return this.products.filter((product) => {
                    const matchesCategory = this.selectedCategory === 'Semua'
                        || product.category === this.selectedCategory;
                    const matchesSearch = !query
                        || product.name.toLowerCase().includes(query)
                        || product.sku.toLowerCase().includes(query);

                    return matchesCategory && matchesSearch;
                });
            },
            get itemCount() {
                return this.cart.reduce((total, item) => total + item.quantity, 0);
            },
            get cartTotal() {
                return this.cart.reduce((total, item) => total + item.price * item.quantity, 0);
            },
            formatCurrency(amount) {
                return new Intl.NumberFormat('id-ID', {
                    style: 'currency',
                    currency: 'IDR',
                    maximumFractionDigits: 0,
                }).format(amount);
            },
            addProduct(product) {
                const item = this.cart.find((cartItem) => cartItem.id === product.id);

                if (item) {
                    item.quantity += 1;
                    return;
                }

                this.cart.push({ ...product, quantity: 1 });
            },
            updateQuantity(item, amount) {
                item.quantity += amount;

                if (item.quantity <= 0) {
                    this.cart = this.cart.filter((cartItem) => cartItem.id !== item.id);
                }
            },
        }"
        class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="grid gap-6 lg:grid-cols-[minmax(0,1fr)_360px]">
                <section class="space-y-5" aria-label="Daftar produk kasir">
                    <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm sm:p-5">
                        <label for="product-search" class="sr-only">Cari produk</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 size-5 -translate-y-1/2 text-gray-400"
                                viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <circle cx="11" cy="11" r="7" stroke-width="1.8" />
                                <path d="m16 16 4 4" stroke-linecap="round" stroke-width="1.8" />
                            </svg>
                            <input id="product-search" type="search" x-model="search"
                                placeholder="Cari nama atau SKU produk..."
                                class="w-full rounded-lg border-gray-300 py-2.5 pl-10 pr-3 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                        </div>

                        <div class="mt-4 flex gap-2 overflow-x-auto pb-1">
                            <button type="button" @click="selectedCategory = 'Semua'"
                                :aria-pressed="selectedCategory === 'Semua'"
                                :class="selectedCategory === 'Semua' ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                class="shrink-0 rounded-full px-4 py-2 text-sm font-medium transition">
                                Semua
                            </button>
                            <template x-for="category in categories" :key="category">
                                <button type="button" @click="selectedCategory = category"
                                    :aria-pressed="selectedCategory === category"
                                    :class="selectedCategory === category ? 'bg-indigo-600 text-white' : 'bg-gray-100 text-gray-600 hover:bg-gray-200'"
                                    class="shrink-0 rounded-full px-4 py-2 text-sm font-medium transition"
                                    x-text="category"></button>
                            </template>
                        </div>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">
                        <template x-for="product in filteredProducts" :key="product.id">
                            <button type="button" @click="addProduct(product)"
                                class="group rounded-xl border border-gray-200 bg-white p-4 text-left shadow-sm transition hover:border-indigo-300 hover:shadow-md focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                                <div class="flex size-11 items-center justify-center rounded-lg bg-indigo-50 text-lg font-semibold uppercase text-indigo-600"
                                    x-text="product.name.charAt(0)"></div>
                                <p class="mt-4 font-semibold text-gray-900 group-hover:text-indigo-700"
                                    x-text="product.name"></p>
                                <p class="mt-1 text-xs text-gray-500" x-text="product.sku"></p>
                                <div class="mt-4 flex items-center justify-between gap-3">
                                    <span class="text-xs text-gray-500" x-text="product.category"></span>
                                    <span class="text-sm font-semibold text-gray-900"
                                        x-text="formatCurrency(product.price)"></span>
                                </div>
                            </button>
                        </template>
                        <div x-show="filteredProducts.length === 0"
                            class="col-span-full rounded-xl border border-dashed border-gray-300 bg-white px-6 py-12 text-center">
                            <p class="font-medium text-gray-900">Produk tidak ditemukan</p>
                            <p class="mt-1 text-sm text-gray-500">Coba kata kunci atau kategori yang berbeda.</p>
                        </div>
                    </div>
                </section>

                <aside class="h-fit rounded-xl border border-gray-200 bg-white shadow-sm lg:sticky lg:top-6"
                    aria-label="Keranjang belanja">
                    <div class="flex items-center justify-between border-b border-gray-100 px-5 py-4">
                        <div>
                            <h3 class="font-semibold text-gray-900">Keranjang</h3>
                            <p class="mt-0.5 text-sm text-gray-500">
                                <span x-text="itemCount"></span> item
                            </p>
                        </div>
                        <span class="flex size-10 items-center justify-center rounded-full bg-indigo-50 text-sm font-semibold text-indigo-700"
                            x-text="itemCount"></span>
                    </div>

                    <div class="max-h-[360px] min-h-32 divide-y divide-gray-100 overflow-y-auto px-5">
                        <template x-for="item in cart" :key="item.id">
                            <div class="flex items-center justify-between gap-3 py-4">
                                <div class="min-w-0">
                                    <p class="truncate text-sm font-medium text-gray-900" x-text="item.name"></p>
                                    <p class="mt-1 text-xs text-gray-500"
                                        x-text="formatCurrency(item.price) + ' / item'"></p>
                                    <p class="mt-1 text-sm font-semibold text-gray-900"
                                        x-text="formatCurrency(item.price * item.quantity)"></p>
                                </div>
                                <div class="flex shrink-0 items-center gap-2">
                                    <button type="button" @click="updateQuantity(item, -1)"
                                        class="flex size-8 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50"
                                        :aria-label="'Kurangi ' + item.name">−</button>
                                    <span class="w-5 text-center text-sm font-medium text-gray-900"
                                        x-text="item.quantity"></span>
                                    <button type="button" @click="updateQuantity(item, 1)"
                                        class="flex size-8 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50"
                                        :aria-label="'Tambah ' + item.name">+</button>
                                </div>
                            </div>
                        </template>
                        <div x-show="cart.length === 0"
                            class="flex min-h-32 flex-col items-center justify-center py-8 text-center">
                            <p class="text-sm font-medium text-gray-700">Keranjang masih kosong</p>
                            <p class="mt-1 text-xs text-gray-500">Pilih produk untuk memulai pesanan.</p>
                        </div>
                    </div>

                    <div class="space-y-3 border-t border-gray-100 px-5 py-5">
                        <div class="flex items-center justify-between text-sm text-gray-600">
                            <span>Subtotal</span>
                            <span class="font-medium text-gray-900" x-text="formatCurrency(cartTotal)"></span>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-100 pt-3">
                            <span class="font-semibold text-gray-900">Total</span>
                            <span class="text-lg font-semibold text-indigo-700"
                                x-text="formatCurrency(cartTotal)"></span>
                        </div>
                        <button type="button" disabled
                            class="w-full cursor-not-allowed rounded-lg bg-indigo-300 px-4 py-3 text-sm font-semibold text-white"
                            title="Pencatatan transaksi belum tersedia">
                            Proses Pembayaran
                        </button>
                        <p class="text-center text-xs text-gray-500">Pencatatan transaksi akan tersedia berikutnya.</p>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
