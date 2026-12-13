<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">Manajemen Persediaan</p>
            <h2 class="mt-1 text-xl font-semibold leading-tight text-gray-800">
                Ubah Bahan Baku
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Perbarui data bahan baku</h3>
                    <p class="mt-1 text-sm text-gray-500">Ubah informasi {{ $bahanBaku->name }}.</p>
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
                <form action="{{ route('admin.bahanbaku.update', $bahanBaku) }}" method="POST"
                    class="space-y-6 p-5 sm:p-7">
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
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama bahan baku</label>
                            <input id="name" name="name" type="text"
                                value="{{ old('name', $bahanBaku->name) }}" required maxlength="255" autofocus
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('name')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category" class="mb-1.5 block text-sm font-medium text-gray-700">Kategori</label>
                            <input id="category" name="category" type="text"
                                value="{{ old('category', $bahanBaku->category) }}" maxlength="255"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('category')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="supplier" class="mb-1.5 block text-sm font-medium text-gray-700">Pemasok</label>
                            <input id="supplier" name="supplier" type="text"
                                value="{{ old('supplier', $bahanBaku->supplier) }}" maxlength="255"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('supplier')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="unit" class="mb-1.5 block text-sm font-medium text-gray-700">Satuan</label>
                            <select id="unit" name="unit" required
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="gram" @selected(old('unit', $bahanBaku->unit) === 'gram')>Gram (g)</option>
                                <option value="kg" @selected(old('unit', $bahanBaku->unit) === 'kg')>Kilogram (kg)</option>
                                <option value="ml" @selected(old('unit', $bahanBaku->unit) === 'ml')>Mililiter (ml)</option>
                                <option value="liter" @selected(old('unit', $bahanBaku->unit) === 'liter')>Liter (L)</option>
                                <option value="pcs" @selected(old('unit', $bahanBaku->unit) === 'pcs')>Pcs / Buah</option>
                                <option value="pack" @selected(old('unit', $bahanBaku->unit) === 'pack')>Pack / Bungkus</option>
                                <option value="botol" @selected(old('unit', $bahanBaku->unit) === 'botol')>Botol / Kaleng</option>
                            </select>
                            @error('unit')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="current_stock" class="mb-1.5 block text-sm font-medium text-gray-700">Stok saat ini</label>
                            <input id="current_stock" name="current_stock" type="number"
                                value="{{ old('current_stock', $bahanBaku->current_stock) }}" required min="0"
                                step="0.01" inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('current_stock')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="minimum_stock" class="mb-1.5 block text-sm font-medium text-gray-700">Stok minimum</label>
                            <input id="minimum_stock" name="minimum_stock" type="number"
                                value="{{ old('minimum_stock', $bahanBaku->minimum_stock) }}" required min="0"
                                step="0.01" inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @error('minimum_stock')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="sm:col-span-2">
                            <label for="purchase_price" class="mb-1.5 block text-sm font-medium text-gray-700">Harga beli per satuan (Rp)</label>
                            <input id="purchase_price" name="purchase_price" type="number"
                                value="{{ old('purchase_price', $bahanBaku->purchase_price) }}" required min="0"
                                step="0.01" inputmode="decimal"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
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
                            Simpan Perubahan
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>
