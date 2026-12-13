<x-app-layout>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">
                {{ __('Bahan Baku') }}
            </h2>
            <p class="mt-1 text-sm text-gray-500">Pantau persediaan bahan baku dan kebutuhan restok cafe Anda.</p>
        </div>
    </x-slot>

    @php
        $totalItems = $bahanBakus->count();
        $lowStockItems = $bahanBakus
            ->filter(fn($item) => $item->current_stock > 0 && $item->current_stock <= $item->minimum_stock)
            ->count();
        $outOfStockItems = $bahanBakus->where('current_stock', '<=', 0)->count();
        $inventoryValue = $bahanBakus->sum(fn($item) => (float) $item->current_stock * (float) $item->purchase_price);

        $stats = [
            ['label' => 'Jenis Bahan Baku', 'value' => $totalItems, 'icon' => 'B'],
            ['label' => 'Perlu Restok', 'value' => $lowStockItems, 'icon' => '!'],
            ['label' => 'Stok Habis', 'value' => $outOfStockItems, 'icon' => '0'],
            [
                'label' => 'Nilai Persediaan',
                'value' => 'Rp' . number_format($inventoryValue, 0, ',', '.'),
                'icon' => 'Rp',
            ],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            @if (session('success'))
                <div role="status"
                    class="rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                    {{ session('success') }}
                </div>
            @endif

            <section aria-label="Statistik bahan baku" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as $stat)
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                                <p class="mt-3 text-2xl font-semibold tracking-tight text-gray-900">{{ $stat['value'] }}
                                </p>
                            </div>
                            <span
                                class="flex size-10 items-center justify-center rounded-lg bg-indigo-50 text-sm font-semibold text-indigo-600"
                                aria-hidden="true">
                                {{ $stat['icon'] }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xs">
                <div
                    class="flex flex-col gap-4 border-b border-gray-100 px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Bahan Baku</h3>
                        <p class="mt-1 text-sm text-gray-500">Pantau stok saat ini dan batas minimum setiap bahan.</p>
                    </div>
                    <a href="{{ route('admin.bahanbaku.create') }}"
                        class="inline-flex shrink-0 items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-xs transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                        <span aria-hidden="true">+</span>
                        Tambah Bahan Baku
                    </a>
                </div>

                <div class="overflow-x-auto px-5 py-3 sm:px-6">
                    <table id="bahanBakuTable" class="min-w-[56rem] w-full table-fixed divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-medium uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Bahan Baku</th>
                                <th scope="col" class="px-5 py-3">Kategori</th>
                                <th scope="col" class="px-5 py-3">Pemasok</th>
                                <th scope="col" class="px-5 py-3 text-right">Stok</th>
                                <th scope="col" class="px-5 py-3 text-right">Harga Beli</th>
                                <th scope="col" class="px-5 py-3 text-center">Status</th>
                                <th scope="col" class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse ($bahanBakus as $bahanBaku)
                                @php
                                    $stockStatus = match (true) {
                                        $bahanBaku->current_stock <= 0 => [
                                            'label' => 'Habis',
                                            'class' => 'bg-rose-50 text-rose-700',
                                        ],
                                        $bahanBaku->current_stock <= $bahanBaku->minimum_stock => [
                                            'label' => 'Perlu restok',
                                            'class' => 'bg-amber-50 text-amber-700',
                                        ],
                                        default => [
                                            'label' => 'Aman',
                                            'class' => 'bg-emerald-50 text-emerald-700',
                                        ],
                                    };
                                @endphp
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <p class="font-medium text-gray-900">{{ $bahanBaku->name }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $bahanBaku->category ?: '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $bahanBaku->supplier ?: '-' }}</td>
                                    <!-- Kolom Stok Saat Ini -->
                                    <td class="whitespace-nowrap px-5 py-4 text-right font-medium text-gray-900">
                                        {{ $bahanBaku->formatted_current_stock }}
                                    </td>
                                    <!-- Kolom Harga Beli -->
                                    <td class="whitespace-nowrap px-5 py-4 text-right text-gray-600">
                                        Rp{{ number_format((float) $bahanBaku->purchase_price, 0, ',', '.') }}
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium {{ $stockStatus['class'] }}">
                                            {{ $stockStatus['label'] }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-4 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.bahanbaku.edit', $bahanBaku) }}"
                                                class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700 transition hover:bg-amber-100">
                                                Ubah
                                            </a>
                                            <form action="{{ route('admin.bahanbaku.destroy', $bahanBaku) }}"
                                                method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus bahan baku ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 transition hover:bg-rose-100">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="px-5 py-12 text-center sm:px-6">
                                        <p class="font-medium text-gray-900">Belum ada data bahan baku</p>
                                        <p class="mt-1 text-sm text-gray-500">Data persediaan bahan baku akan muncul di
                                            halaman ini.</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>

    @if ($bahanBakus->isNotEmpty())
        <script type="module">
            new DataTable('#bahanBakuTable', {
                pagingType: 'simple_numbers',
                language: {
                    search: 'Cari bahan baku:',
                    lengthMenu: 'Tampilkan _MENU_ bahan',
                    info: 'Menampilkan _START_ sampai _END_ dari _TOTAL_ bahan',
                    infoEmpty: 'Tidak ada bahan baku',
                    zeroRecords: 'Bahan baku tidak ditemukan',
                    emptyTable: 'Belum ada data bahan baku',
                },
                columnDefs: [{
                    orderable: false,
                    targets: [-1, -2],
                }],
            });
        </script>
    @endif
</x-app-layout>
