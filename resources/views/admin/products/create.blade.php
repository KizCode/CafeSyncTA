<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">Manajemen Produk</p>
            <h2 class="mt-1 text-xl font-semibold leading-tight text-gray-800">Tambah Produk</h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-4xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div>
                <h3 class="text-lg font-semibold text-gray-900">Data produk baru</h3>
                <p class="mt-1 text-sm text-gray-500">Isi informasi produk dan komposisi resep untuk menghitung HPP.</p>
            </div>
            <section class="rounded-xl border border-gray-200 bg-white shadow-sm">
                @include('admin.products._form', ['product' => null])
            </section>
        </div>
    </div>
</x-app-layout>
