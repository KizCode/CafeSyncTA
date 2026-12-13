<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">Manajemen Persediaan</p>
            <h2 class="mt-1 text-xl font-semibold leading-tight text-gray-800">
                Tambah Bahan Baku
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Data bahan baku baru</h3>
                    <p class="mt-1 text-sm text-gray-500">Masukkan informasi bahan dan jumlah persediaan awal.</p>
                </div>
                <a href="{{ route('admin.bahanbaku.index') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m15 18-6-6 6-6M9 12h12" stroke-linecap="round" stroke-linejoin="round"
                            stroke-width="2" />
                    </svg>
                    Kembali
                </a>
            </div>

            <section class="rounded-xl border border-gray-200 bg-white shadow-xs">
                <form action="{{ route('admin.bahanbaku.store') }}" method="POST" class="space-y-6 p-5 sm:p-7">
                    @csrf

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
                        <div class="grid gap-5 sm:col-span-2 sm:grid-cols-2">
                            <div>
                                <label for="existingBahanBaku"
                                    class="mb-1.5 block text-sm font-medium text-gray-700">Pilih bahan yang sudah ada</label>
                                <select id="existingBahanBaku"
                                    class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                    <option value="">-- Pilih bahan terdaftar --</option>
                                    @foreach ($bahanBakus as $bahanBaku)
                                        <option value="{{ $bahanBaku->name }}"
                                            @selected(old('name') === $bahanBaku->name)>
                                            {{ $bahanBaku->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="mt-1.5 text-xs text-gray-500">Memilih bahan akan menambahkan stok ke data yang sudah ada.</p>
                            </div>

                            <div>
                                <label for="name"
                                    class="mb-1.5 block text-sm font-medium text-gray-700">Atau masukkan nama baru</label>
                                <input id="name" name="name" type="text" value="{{ old('name') }}" required
                                    maxlength="255" autofocus autocomplete="off"
                                    @readonly($bahanBakus->contains('name', old('name')))
                                    class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                    placeholder="Contoh: Biji kopi arabika">
                                <p class="mt-1.5 text-xs text-gray-500">Isi nama baru jika bahan belum terdaftar.</p>
                                @error('name')
                                    <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div>
                            <label for="category"
                                class="mb-1.5 block text-sm font-medium text-gray-700">Kategori</label>
                            <input id="category" name="category" type="text" value="{{ old('category') }}"
                                maxlength="255"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: Bahan minuman">
                            @error('category')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="supplier" class="mb-1.5 block text-sm font-medium text-gray-700">Pemasok</label>
                            <input id="supplier" name="supplier" type="text" value="{{ old('supplier') }}"
                                maxlength="255"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Nama pemasok (opsional)">
                            @error('supplier')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="unit" class="mb-1.5 block text-sm font-medium text-gray-700">Satuan</label>
                            <select id="unit" name="unit" required
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="" disabled
                                    {{ old('unit', $bahanBaku->unit ?? '') === '' ? 'selected' : '' }}>
                                    -- Pilih Satuan --
                                </option>
                                <optgroup label="Berat">
                                    <option value="gram"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'gram' ? 'selected' : '' }}>Gram (g)
                                    </option>
                                    <option value="kg"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'kg' ? 'selected' : '' }}>Kilogram
                                        (kg)</option>
                                </optgroup>
                                <optgroup label="Volume">
                                    <option value="ml"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'ml' ? 'selected' : '' }}>Mililiter
                                        (ml)</option>
                                    <option value="liter"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'liter' ? 'selected' : '' }}>Liter
                                        (L)</option>
                                </optgroup>
                                <optgroup label="Kemasan / Satuan">
                                    <option value="pcs"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'pcs' ? 'selected' : '' }}>Pcs /
                                        Buah</option>
                                    <option value="pack"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'pack' ? 'selected' : '' }}>Pack /
                                        Bungkus</option>
                                    <option value="botol"
                                        {{ old('unit', $bahanBaku->unit ?? '') === 'botol' ? 'selected' : '' }}>Botol /
                                        Kaleng</option>
                                </optgroup>
                            </select>
                            @error('unit')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="current_stock" class="mb-1.5 block text-sm font-medium text-gray-700">Stok saat
                                ini</label>
                            <input id="current_stock" name="current_stock" type="number"
                                value="{{ old('current_stock', '0') }}" required min="0" step="0.01"
                                inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('current_stock')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="minimum_stock" class="mb-1.5 block text-sm font-medium text-gray-700">Stok
                                minimum</label>
                            <input id="minimum_stock" name="minimum_stock" type="number"
                                value="{{ old('minimum_stock', '0') }}" required min="0" step="0.01"
                                inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('minimum_stock')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="purchase_price" class="mb-1.5 block text-sm font-medium text-gray-700">Harga
                                beli per satuan (Rp)</label>
                            <input id="purchase_price" name="purchase_price" type="number"
                                value="{{ old('purchase_price', '0') }}" required min="0" step="0.01"
                                inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: 75000">
                            @error('purchase_price')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.bahanbaku.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Simpan Bahan Baku
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
    <script>
        (() => {
            const existingBahanBaku = document.getElementById('existingBahanBaku');
            const nameInput = document.getElementById('name');

            existingBahanBaku.addEventListener('change', () => {
                if (existingBahanBaku.value) {
                    nameInput.value = existingBahanBaku.value;
                    nameInput.readOnly = true;
                    return;
                }

                nameInput.value = '';
                nameInput.readOnly = false;
                nameInput.focus();
            });
        })();
    </script>
</x-app-layout>
