<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Produk</h2>
            <p class="mt-1 text-sm text-gray-500">Kelola produk, resep bahan baku, dan perhitungan HPP.</p>
        </div>
    </x-slot>

    @php
        $averageMargin = $products->isEmpty() ? 0 : $products->avg('margin_percentage');
        $stats = [
            ['label' => 'Total Produk', 'value' => $products->count(), 'icon' => '▦'],
            ['label' => 'Rata-rata Margin', 'value' => number_format($averageMargin, 2, ',', '.') . '%', 'icon' => '%'],
            ['label' => 'Produk Aktif', 'value' => $products->where('is_active', true)->count(), 'icon' => '✓'],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status" class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section aria-label="Statistik produk" class="grid gap-4 sm:grid-cols-3">
                @foreach ($stats as $stat)
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                                <p class="mt-3 text-2xl font-semibold tracking-tight text-gray-900">{{ $stat['value'] }}</p>
                            </div>
                            <span class="flex size-10 items-center justify-center rounded-lg bg-indigo-50 text-lg font-semibold text-indigo-600" aria-hidden="true">
                                {{ $stat['icon'] }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Produk</h3>
                        <p class="mt-1 text-sm text-gray-500">HPP dihitung dari komposisi resep dan harga bahan baku.</p>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row">
                        <a href="{{ route('cashier.index') }}"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Buka Kasir
                        </a>
                        <a href="{{ route('admin.products.create') }}"
                            class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            <span aria-hidden="true">+</span>
                            Tambah Produk
                        </a>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-medium uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Nama &amp; SKU</th>
                                <th scope="col" class="px-5 py-3">Kategori</th>
                                <th scope="col" class="px-5 py-3 text-right">HPP (Modal)</th>
                                <th scope="col" class="px-5 py-3 text-right">Harga Jual</th>
                                <th scope="col" class="px-5 py-3 text-right">Keuntungan</th>
                                <th scope="col" class="px-5 py-3 text-center">Status</th>
                                <th scope="col" class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <p class="font-medium text-gray-900">{{ $product->name }}</p>
                                        <p class="mt-0.5 text-xs text-gray-500">{{ $product->sku }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $product->category }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right text-gray-700">
                                        Rp{{ number_format((float) $product->hpp, 2, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-gray-900">
                                        Rp{{ number_format((float) $product->selling_price, 2, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <p class="font-medium {{ $product->profit >= 0 ? 'text-emerald-700' : 'text-rose-700' }}">
                                            Rp{{ number_format($product->profit, 2, ',', '.') }}
                                        </p>
                                        <p class="mt-0.5 text-xs text-gray-500">{{ number_format($product->margin_percentage, 2, ',', '.') }}%</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $product->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-gray-100 text-gray-600' }}">
                                            {{ $product->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-right">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('admin.products.edit', $product) }}" class="font-medium text-indigo-600 hover:text-indigo-800">
                                                Ubah
                                            </a>
                                            <form action="{{ route('admin.products.destroy', $product) }}" method="POST"
                                                onsubmit="return confirm('Hapus produk ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="font-medium text-rose-600 hover:text-rose-800">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center sm:px-6">
                                        <p class="font-medium text-gray-900">Belum ada produk</p>
                                        <p class="mt-1 text-sm text-gray-500">Produk baru akan muncul di halaman ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
