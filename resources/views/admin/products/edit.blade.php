<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">Manajemen Produk</p>
            <h2 class="mt-1 text-xl font-semibold leading-tight text-gray-800">Ubah Produk</h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">{{ $product->name }}</h3>
                <p class="mt-1 text-sm text-gray-500">Perbarui data dan komposisi resep produk.</p>
            </div>
            <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
                @php
                    $initialRecipes = collect(old('recipes', $recipeRows ?? []))
                        ->values()
                        ->map(
                            fn($recipe, $index) => [
                                '_key' => $index,
                                'bahan_baku_id' => $recipe['bahan_baku_id'] ?? '',
                                'quantity' => $recipe['quantity'] ?? '',
                                'unit' => $recipe['unit'] ?? 'gram',
                            ],
                        )
                        ->all();
                    $ingredientOptions = $bahanBakus
                        ->map(
                            fn($bahanBaku) => [
                                'id' => $bahanBaku->id,
                                'name' => $bahanBaku->name,
                                'unit' => strtolower($bahanBaku->unit),
                                'purchase_price' => (float) $bahanBaku->purchase_price,
                            ],
                        )
                        ->values();
                @endphp

                <form action="{{ route('admin.products.update', $product) }}" method="POST" class="space-y-7 p-5 sm:p-7"
                    x-data="productForm({
                        ingredients: @js($ingredientOptions),
                        rows: @js($initialRecipes),
                        sellingPrice: @js(old('selling_price', $product->selling_price)),
                    })">
                    @csrf
                    @method('PUT')

                    @if ($errors->any())
                        <div role="alert"
                            class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
                            <p class="font-medium">Periksa kembali data yang dimasukkan.</p>
                            <ul class="mt-2 list-inside list-disc space-y-1">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="existingBahanBaku" class="mb-1.5 block text-sm font-medium text-gray-700">Pilih
                                bahan yang sudah ada</label>
                            <select id="existingBahanBaku"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="">-- Pilih bahan terdaftar --</option>
                                @foreach ($bahanBakus as $bahanBaku)
                                    <option value="{{ $bahanBaku->name }}" @selected(old('name') === $bahanBaku->name)>
                                        {{ $bahanBaku->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1.5 text-xs text-gray-500">Memilih bahan akan menambahkan stok ke data yang
                                sudah ada.</p>
                        </div>

                        <div>
                            <label for="sku" class="mb-1.5 block text-sm font-medium text-gray-700">SKU</label>
                            <input id="sku" name="sku" type="text" value="{{ old('sku', $product->sku) }}"
                                required maxlength="100"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: DR-001">
                            @error('sku')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="category"
                                class="mb-1.5 block text-sm font-medium text-gray-700">Kategori</label>
                            <input id="category" name="category" type="text"
                                value="{{ old('category', $product->category) }}" required maxlength="100"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: Minuman">
                            @error('category')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="selling_price" class="mb-1.5 block text-sm font-medium text-gray-700">Harga jual
                                (Rp)</label>
                            <input id="selling_price" name="selling_price" type="number" x-model.number="sellingPrice"
                                value="{{ old('selling_price', $product->selling_price) }}" required min="0"
                                step="0.01" inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: 25000">
                            @error('selling_price')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <input type="hidden" name="is_active" value="0">
                            <label class="inline-flex items-center gap-2 text-sm font-medium text-gray-700">
                                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product->is_active))
                                    class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                Produk aktif
                            </label>
                        </div>
                    </div>

                    <section class="space-y-4 border-t border-gray-100 pt-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900">Komposisi Resep / Bahan Baku</h3>
                                <p class="mt-1 text-sm text-gray-500">Masukkan takaran bahan untuk satu porsi produk.
                                </p>
                            </div>
                            <button type="button" @click="addRow()"
                                class="inline-flex items-center gap-2 rounded-lg border border-indigo-200 bg-indigo-50 px-3.5 py-2 text-sm font-medium text-indigo-700 transition hover:bg-indigo-100">
                                <span aria-hidden="true">+</span>
                                Tambah Bahan
                            </button>
                        </div>

                        <div class="space-y-3">
                            <template x-for="(row, index) in rows" :key="row._key">
                                <div
                                    class="grid gap-3 rounded-lg border border-gray-200 bg-gray-50 p-4 sm:grid-cols-[minmax(0,1fr)_8rem_8rem_auto] sm:items-end">
                                    <div>
                                        <label :for="'ingredient-' + row._key"
                                            class="mb-1.5 block text-xs font-medium text-gray-600">Bahan baku</label>
                                        <select :id="'ingredient-' + row._key"
                                            :name="'recipes[' + index + '][bahan_baku_id]'"
                                            x-model.number="row.bahan_baku_id" @change="setDefaultUnit(row)" required
                                            class="block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="">Pilih bahan baku</option>
                                            @foreach ($bahanBakus as $bahanBaku)
                                                <option value="{{ $bahanBaku->id }}">{{ $bahanBaku->name }}
                                                    ({{ $bahanBaku->unit }})</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label :for="'quantity-' + row._key"
                                            class="mb-1.5 block text-xs font-medium text-gray-600">Takaran</label>
                                        <input :id="'quantity-' + row._key" :name="'recipes[' + index + '][quantity]'"
                                            type="number" x-model.number="row.quantity" min="0.001" step="0.001"
                                            required
                                            class="block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    </div>
                                    <div>
                                        <label :for="'unit-' + row._key"
                                            class="mb-1.5 block text-xs font-medium text-gray-600">Satuan</label>
                                        <select :id="'unit-' + row._key" :name="'recipes[' + index + '][unit]'"
                                            x-model="row.unit" required
                                            class="block w-full rounded-lg border-gray-300 bg-white text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="gram">gram</option>
                                            <option value="ml">ml</option>
                                            <option value="pcs">pcs</option>
                                        </select>
                                    </div>
                                    <button type="button" @click="rows.splice(index, 1)" aria-label="Hapus bahan"
                                        class="inline-flex size-10 items-center justify-center rounded-lg border border-rose-200 bg-white text-rose-600 hover:bg-rose-50">
                                        <span aria-hidden="true">×</span>
                                    </button>
                                    <p class="text-xs text-rose-700 sm:col-span-4"
                                        x-show="ingredientFor(row) && !compatible(ingredientFor(row), row.unit)">
                                        Satuan takaran tidak sesuai dengan satuan harga bahan baku ini.
                                    </p>
                                </div>
                            </template>
                            <div x-show="rows.length === 0"
                                class="rounded-lg border border-dashed border-gray-300 px-4 py-7 text-center">
                                <p class="text-sm text-gray-600">Belum ada bahan dalam resep.</p>
                                <p class="mt-1 text-xs text-gray-500">Tambahkan bahan agar HPP dapat dihitung otomatis.
                                </p>
                            </div>
                        </div>

                        <div class="rounded-lg border border-indigo-100 bg-indigo-50/70 p-4">
                            <div class="grid gap-4 sm:grid-cols-2">
                                <div>
                                    <p class="text-sm font-medium text-indigo-900">Estimasi total HPP</p>
                                    <p class="mt-1 text-xl font-semibold text-indigo-950"
                                        x-text="formatCurrency(estimatedHpp)"></p>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-indigo-900">Estimasi keuntungan</p>
                                    <p class="mt-1 text-xl font-semibold text-indigo-950"
                                        x-text="formatCurrency(Number(sellingPrice || 0) - estimatedHpp)"></p>
                                </div>
                            </div>
                            <p class="mt-3 text-xs text-rose-700" x-show="hasInvalidRows">
                                Lengkapi setiap baris resep dan gunakan satuan yang sesuai sebelum menyimpan.
                            </p>
                            @if ($bahanBakus->isEmpty())
                                <p class="mt-3 text-xs text-amber-800">Belum ada bahan baku. Tambahkan bahan baku
                                    terlebih dahulu agar dapat menyusun resep.</p>
                            @endif
                        </div>
                    </section>

                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.products.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" :disabled="hasInvalidRows"
                            class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50">
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
