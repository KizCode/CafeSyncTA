<x-app-layout>
    <x-slot name="header">
          <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ __('Ringkasan') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">Gambaran singkat performa toko Anda.</p>
            </div>
            <p class="text-sm text-gray-500">Diperbarui baru saja</p>
        </div>
    </x-slot>

    @php
        $stats = [
            ['label' => 'Total Pendapatan', 'value' => '$48,294', 'change' => '+12.8%', 'note' => 'dibanding bulan lalu', 'icon' => '$'],
            ['label' => 'Total Pesanan', 'value' => '1,284', 'change' => '+8.2%', 'note' => 'dibanding bulan lalu', 'icon' => '#'],
            ['label' => 'Produk Terjual', 'value' => '3,642', 'change' => '+5.4%', 'note' => 'dibanding bulan lalu', 'icon' => '↗'],
            ['label' => 'Rata-rata Pesanan', 'value' => '$37.61', 'change' => '+2.1%', 'note' => 'dibanding bulan lalu', 'icon' => '∅'],
        ];

        // $categories = [
        //     ['name' => 'Kopi', 'amount' => '$37,380', 'percent' => 42, 'color' => '#4f46e5'],
        //     ['name' => 'Teh & Minuman', 'amount' => '$23,140', 'percent' => 26, 'color' => '#0ea5e9'],
        //     ['name' => 'Pastri', 'amount' => '$16,020', 'percent' => 18, 'color' => '#f59e0b'],
        //     ['name' => 'Produk', 'amount' => '$12,460', 'percent' => 14, 'color' => '#10b981'],
        // ];

        // $weeklyRevenue = [
        //     ['day' => 'Sen', 'revenue' => 58, 'orders' => 38],
        //     ['day' => 'Sel', 'revenue' => 72, 'orders' => 46],
        //     ['day' => 'Rab', 'revenue' => 49, 'orders' => 34],
        //     ['day' => 'Kam', 'revenue' => 84, 'orders' => 58],
        //     ['day' => 'Jum', 'revenue' => 68, 'orders' => 44],
        //     ['day' => 'Sab', 'revenue' => 96, 'orders' => 70],
        //     ['day' => 'Min', 'revenue' => 77, 'orders' => 51],
        // ];

        // $topProducts = [
        //     ['name' => 'House Blend', 'category' => 'Kopi', 'sold' => 842, 'revenue' => '$8,420', 'percent' => 88, 'color' => 'indigo'],
        //     ['name' => 'Oat Milk Latte', 'category' => 'Kopi', 'sold' => 624, 'revenue' => '$6,240', 'percent' => 72, 'color' => 'sky'],
        //     ['name' => 'Butter Croissant', 'category' => 'Pastri', 'sold' => 486, 'revenue' => '$3,402', 'percent' => 56, 'color' => 'amber'],
        //     ['name' => 'Matcha Latte', 'category' => 'Teh & Minuman', 'sold' => 358, 'revenue' => '$3,222', 'percent' => 43, 'color' => 'emerald'],
        // ];

        $products = [
            ['name' => 'House Blend', 'sku' => 'CF-001', 'category' => 'Kopi', 'price' => '$10.00', 'stock' => 124, 'sold' => 842, 'status' => 'Tersedia', 'statusColor' => 'emerald'],
            ['name' => 'Oat Milk Latte', 'sku' => 'DR-014', 'category' => 'Minuman', 'price' => '$10.00', 'stock' => 86, 'sold' => 624, 'status' => 'Tersedia', 'statusColor' => 'emerald'],
            ['name' => 'Butter Croissant', 'sku' => 'PT-006', 'category' => 'Pastri', 'price' => '$7.00', 'stock' => 18, 'sold' => 486, 'status' => 'Stok menipis', 'statusColor' => 'amber'],
            ['name' => 'Matcha Latte', 'sku' => 'DR-021', 'category' => 'Minuman', 'price' => '$9.00', 'stock' => 52, 'sold' => 358, 'status' => 'Tersedia', 'statusColor' => 'emerald'],
            ['name' => 'Cafe Ceramic Mug', 'sku' => 'MR-003', 'category' => 'Produk', 'price' => '$18.00', 'stock' => 0, 'sold' => 142, 'status' => 'Stok habis', 'statusColor' => 'rose'],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section aria-label="Statistik toko" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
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
                        <p class="mt-4 text-sm">
                            <span class="font-semibold text-emerald-600">{{ $stat['change'] }}</span>
                            <span class="text-gray-500">{{ $stat['note'] }}</span>
                        </p>
                    </article>
                @endforeach
            </section>

            {{-- <section class="grid gap-6 xl:grid-cols-3">
                <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6 xl:col-span-2">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Rincian Penjualan</h3>
                                <p class="mt-1 text-sm text-gray-500">Pendapatan selama 12 bulan terakhir</p>
                        </div>
                        <label class="sr-only" for="salesMonth">Periode penjualan</label>
                        <select id="salesMonth" class="rounded-lg border-gray-300 py-2 pl-3 pr-9 text-sm text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option>12 bulan terakhir</option>
                            <option>Tahun ini</option>
                        </select>
                    </div>
                    <div class="mt-6 overflow-x-auto">
                        <svg class="h-64 min-w-[36rem] w-full" viewBox="0 0 760 260" role="img" aria-label="Pendapatan penjualan meningkat sepanjang tahun dan mencapai puncak pada bulan Desember">
                            <defs>
                                <linearGradient id="salesFill" x1="0" x2="0" y1="0" y2="1">
                                    <stop offset="0%" stop-color="#6366f1" stop-opacity=".2" />
                                    <stop offset="100%" stop-color="#6366f1" stop-opacity="0" />
                                </linearGradient>
                            </defs>
                            <g stroke="#e5e7eb" stroke-dasharray="4 5">
                                <line x1="54" y1="34" x2="744" y2="34" />
                                <line x1="54" y1="84" x2="744" y2="84" />
                                <line x1="54" y1="134" x2="744" y2="134" />
                                <line x1="54" y1="184" x2="744" y2="184" />
                                <line x1="54" y1="234" x2="744" y2="234" />
                            </g>
                            <g fill="#9ca3af" font-size="11">
                                <text x="4" y="38">$12k</text>
                                <text x="4" y="88">$9k</text>
                                <text x="4" y="138">$6k</text>
                                <text x="4" y="188">$3k</text>
                                <text x="24" y="238">$0</text>
                                <text x="54" y="254">Jan</text>
                                <text x="115" y="254">Feb</text>
                                <text x="176" y="254">Mar</text>
                                <text x="237" y="254">Apr</text>
                                <text x="298" y="254">Mei</text>
                                <text x="359" y="254">Jun</text>
                                <text x="420" y="254">Jul</text>
                                <text x="481" y="254">Agu</text>
                                <text x="542" y="254">Sep</text>
                                <text x="603" y="254">Okt</text>
                                <text x="664" y="254">Nov</text>
                                <text x="725" y="254">Des</text>
                            </g>
                            <path d="M54 190 L115 176 L176 183 L237 150 L298 158 L359 132 L420 141 L481 106 L542 116 L603 78 L664 88 L725 48 L725 234 L54 234 Z" fill="url(#salesFill)" />
                            <path d="M54 190 L115 176 L176 183 L237 150 L298 158 L359 132 L420 141 L481 106 L542 116 L603 78 L664 88 L725 48" fill="none" stroke="#4f46e5" stroke-linecap="round" stroke-linejoin="round" stroke-width="3" />
                            <g fill="#fff" stroke="#4f46e5" stroke-width="2">
                                <circle cx="54" cy="190" r="4" />
                                <circle cx="115" cy="176" r="4" />
                                <circle cx="176" cy="183" r="4" />
                                <circle cx="237" cy="150" r="4" />
                                <circle cx="298" cy="158" r="4" />
                                <circle cx="359" cy="132" r="4" />
                                <circle cx="420" cy="141" r="4" />
                                <circle cx="481" cy="106" r="4" />
                                <circle cx="542" cy="116" r="4" />
                                <circle cx="603" cy="78" r="4" />
                                <circle cx="664" cy="88" r="4" />
                                <circle cx="725" cy="48" r="4" />
                            </g>
                        </svg>
                    </div>
                </article>

                <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Penjualan per Kategori</h3>
                        <p class="mt-1 text-sm text-gray-500">Distribusi pendapatan</p>
                    </div>
                    <div class="mt-6 flex justify-center">
                        <div class="relative flex size-52 items-center justify-center rounded-full" role="img" aria-label="Penjualan per kategori: kopi 42 persen, teh dan minuman 26 persen, pastri 18 persen, produk 14 persen" style="background: conic-gradient(#4f46e5 0% 42%, #0ea5e9 42% 68%, #f59e0b 68% 86%, #10b981 86% 100%);">
                            <div class="flex size-32 flex-col items-center justify-center rounded-full bg-white">
                                <span class="text-2xl font-bold text-gray-900">$89,000</span>
                                <span class="mt-1 text-xs text-gray-500">Total penjualan</span>
                            </div>
                        </div>
                    </div>
                    <ul class="mt-6 space-y-4">
                        @foreach ($categories as $category)
                            <li>
                                <div class="mb-2 flex items-center gap-2 text-sm">
                                    <span class="size-2.5 rounded-full" style="background-color: {{ $category['color'] }}" aria-hidden="true"></span>
                                    <span class="text-gray-700">{{ $category['name'] }}</span>
                                    <span class="ml-auto text-gray-500">{{ $category['amount'] }}</span>
                                    <span class="w-10 text-right font-semibold text-gray-900">{{ $category['percent'] }}%</span>
                                </div>
                                <div class="h-1.5 overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="{{ $category['name'] }}" aria-valuenow="{{ $category['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                    <div class="h-full rounded-full" style="width: {{ $category['percent'] }}%; background-color: {{ $category['color'] }}"></div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section> --}}

            {{-- <section class="grid gap-6 xl:grid-cols-2">
                <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex flex-wrap items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Pendapatan Mingguan</h3>
                            <div class="mt-2 flex flex-wrap gap-4 text-sm text-gray-500">
                                <span class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-indigo-600"></span>Pendapatan</span>
                                <span class="flex items-center gap-2"><span class="size-2.5 rounded-full bg-indigo-200"></span>Pesanan</span>
                            </div>
                        </div>
                        <label class="sr-only" for="revenueRange">Rentang pendapatan</label>
                        <select id="revenueRange" class="rounded-lg border-gray-300 py-2 pl-3 pr-9 text-sm text-gray-700 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            <option>Minggu ini</option>
                            <option>Minggu lalu</option>
                        </select>
                    </div>
                    <div class="mt-7 flex h-56 items-end justify-between gap-3 border-b border-gray-200 px-1" role="img" aria-label="Pendapatan dan jumlah pesanan mingguan, dari Senin hingga Minggu">
                        @foreach ($weeklyRevenue as $day)
                            <div class="flex h-full flex-1 flex-col items-center justify-end gap-2">
                                <div class="flex h-48 w-full items-end justify-center gap-1">
                                    <div class="w-3 rounded-t bg-indigo-600 sm:w-5" style="height: {{ $day['revenue'] }}%" title="Pendapatan: {{ $day['revenue'] }}%"></div>
                                    <div class="w-3 rounded-t bg-indigo-200 sm:w-5" style="height: {{ $day['orders'] }}%" title="Pesanan: {{ $day['orders'] }}%"></div>
                                </div>
                                <span class="pb-2 text-xs text-gray-500">{{ $day['day'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </article>

                <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                    <div class="flex items-center justify-between gap-4">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">Produk Terlaris</h3>
                            <p class="mt-1 text-sm text-gray-500">Produk dengan penjualan terbaik bulan ini</p>
                        </div>
                        <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Lihat semua</a>
                    </div>
                    <ul class="mt-5 divide-y divide-gray-100">
                        @foreach ($topProducts as $product)
                            <li class="flex items-center gap-4 py-4 first:pt-0 last:pb-0">
                                <span class="flex size-11 shrink-0 items-center justify-center rounded-lg bg-{{ $product['color'] }}-50 text-sm font-bold text-{{ $product['color'] }}-700" aria-hidden="true">
                                    {{ strtoupper(substr($product['name'], 0, 1)) }}
                                </span>
                                <div class="min-w-0 flex-1">
                                    <div class="flex items-baseline justify-between gap-3">
                                        <div class="min-w-0">
                                            <p class="truncate text-sm font-medium text-gray-900">{{ $product['name'] }}</p>
                                            <p class="mt-1 text-xs text-gray-500">{{ $product['category'] }} · {{ number_format($product['sold']) }} terjual</p>
                                        </div>
                                        <span class="shrink-0 text-sm font-semibold text-gray-900">{{ $product['revenue'] }}</span>
                                    </div>
                                    <div class="mt-3 h-1.5 overflow-hidden rounded-full bg-gray-100" role="progressbar" aria-label="{{ $product['name'] }} share of sales" aria-valuenow="{{ $product['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                                        <div class="h-full rounded-full bg-indigo-600" style="width: {{ $product['percent'] }}%"></div>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </article>
            </section> --}}

            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-5 sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Produk</h3>
                        <p class="mt-1 text-sm text-gray-500">Ringkasan stok dan penjualan</p>
                    </div>
                    <a href="#" class="text-sm font-medium text-indigo-600 hover:text-indigo-700">Lihat semua</a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-medium uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Produk</th>
                                <th scope="col" class="px-5 py-3">Kategori</th>
                                <th scope="col" class="px-5 py-3">Harga</th>
                                <th scope="col" class="px-5 py-3">Stok</th>
                                <th scope="col" class="px-5 py-3">Terjual</th>
                                <th scope="col" class="px-5 py-3 text-center">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <p class="font-medium text-gray-900">{{ $product['name'] }}</p>
                                        <p class="mt-1 text-xs text-gray-500">Kode produk: {{ $product['sku'] }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $product['category'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $product['price'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $product['stock'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ number_format($product['sold']) }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium
                                            @if ($product['statusColor'] === 'emerald') bg-emerald-50 text-emerald-700
                                            @elseif ($product['statusColor'] === 'amber') bg-amber-50 text-amber-700
                                            @else bg-rose-50 text-rose-700 @endif">
                                            {{ $product['status'] }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 px-5 py-4 sm:px-6">
                    <p class="text-sm text-gray-500">Menampilkan <span class="font-medium text-gray-700">{{ count($products) }}</span> dari 48 produk</p>
                    <nav aria-label="Navigasi halaman produk">
                        <ul class="flex items-center gap-1">
                            <li><span class="flex size-9 items-center justify-center rounded-lg border border-gray-200 text-gray-400" aria-label="Halaman sebelumnya">&lsaquo;</span></li>
                            <li><span class="flex size-9 items-center justify-center rounded-lg bg-indigo-600 text-sm font-medium text-white" aria-current="page">1</span></li>
                            <li><a href="#" class="flex size-9 items-center justify-center rounded-lg text-sm text-gray-600 hover:bg-gray-100">2</a></li>
                            <li><a href="#" class="flex size-9 items-center justify-center rounded-lg text-sm text-gray-600 hover:bg-gray-100">3</a></li>
                            <li><span class="flex size-9 items-center justify-center text-sm text-gray-400" aria-hidden="true">…</span></li>
                            <li><a href="#" class="flex size-9 items-center justify-center rounded-lg text-sm text-gray-600 hover:bg-gray-100">10</a></li>
                            <li><a href="#" class="flex size-9 items-center justify-center rounded-lg border border-gray-200 text-gray-600 hover:bg-gray-50" aria-label="Halaman berikutnya">&rsaquo;</a></li>
                        </ul>
                    </nav>
                </div>
            </section>

    </div>
</x-app-layout>
