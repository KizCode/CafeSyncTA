<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-end justify-between gap-3">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ __('Ringkasan') }}
                </h2>
                <p class="mt-1 text-sm text-gray-500">Gambaran singkat performa dan data pengguna toko Anda.</p>
            </div>
        </div>
    </x-slot>

    @php
        $stats = [
            ['label' => 'Total Pengguna', 'value' => $users->count(), 'icon' => '👥'],
            [
                'label' => 'Admin',
                'value' => $users->where('role', 'admin')->count(),
                'change' => 'Aktif',
                'note' => 'administrator',
                'icon' => '🛡️',
            ],
            [
                'label' => 'Kasir',
                'value' => $users->where('role', 'kasir')->count(),
                'change' => 'Aktif',
                'note' => 'staf kasir',
                'icon' => '🧾',
            ],
            [
                'label' => 'Terverifikasi',
                'value' => $users->whereNotNull('email_verified_at')->count(),
                'change' => '100%',
                'note' => 'email terverifikasi',
                'icon' => '✓',
            ],
        ];
    @endphp

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-7xl space-y-6 px-4 sm:px-6 lg:px-8">
            <section aria-label="Statistik pengguna" class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
                @foreach ($stats as $stat)
                    <article class="rounded-xl border border-gray-200 bg-white p-5 shadow-xs">
                        <div class="flex items-start justify-between gap-4">
                            <div>
                                <p class="text-sm font-medium text-gray-500">{{ $stat['label'] }}</p>
                                <p class="mt-3 text-2xl font-semibold tracking-tight text-gray-900">{{ $stat['value'] }}
                                </p>
                            </div>
                            <span
                                class="flex size-10 items-center justify-center rounded-lg bg-indigo-50 text-lg font-semibold text-indigo-600"
                                aria-hidden="true">
                                {{ $stat['icon'] }}
                            </span>
                        </div>
                    </article>
                @endforeach
            </section>

            <section class="h-fit overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xs">
                <div class="flex items-center justify-between gap-4 border-b border-gray-100 px-5 py-5 sm:px-6">
                    <div>
                        <h3 class="text-lg font-semibold text-gray-900">Daftar Pengguna</h3>
                        <p class="mt-1 text-sm text-gray-500">Kelola akun admin dan kasir yang terdaftar</p>
                    </div>
                    {{-- <a href="{{ route('admin.users.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2 text-sm font-medium text-white shadow-xs hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 transition">
                        <span>+</span> Tambah Pengguna
                    </a> --}}
                </div>
                <div class="overflow-x-auto mx-auto max-w-full px-5 py-3 sm:px-6">
                    <table id="usersTable" class="min-w-full divide-y divide-gray-200 text-left text-sm">
                        <thead class="bg-gray-50 text-xs font-medium uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-5 py-3 sm:px-6">Pengguna</th>
                                <th scope="col" class="px-5 py-3">Email</th>
                                <th scope="col" class="px-5 py-3 text-center">Peran</th>
                                <th scope="col" class="px-5 py-3">Bergabung</th>
                                {{-- <th scope="col" class="px-5 py-3 text-center">Status</th> --}}
                                <th scope="col" class="px-5 py-3 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($users as $user)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-4 sm:px-6">
                                        <p class="font-medium text-gray-900">{{ $user->name }}</p>
                                        <p class="mt-1 text-xs text-gray-500">@ {{ $user->username }}</p>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $user->email }}</td>
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium capitalize
                                            @if ($user->role === 'admin') bg-indigo-50 text-indigo-700
                                            @elseif ($user->role === 'kasir') bg-amber-50 text-amber-700
                                            @else bg-gray-100 text-gray-700 @endif">
                                            {{ $user->role }}
                                        </span>
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">
                                        {{ $user->created_at?->format('d M Y') ?? '-' }}
                                    </td>
                                    {{-- <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <span
                                            class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium
                                            @if ($user->email_verified_at) bg-emerald-50 text-emerald-700
                                            @else bg-amber-50 text-amber-700 @endif">
                                            {{ $user->email_verified_at ? 'Terverifikasi' : 'Belum Verifikasi' }}
                                        </span>
                                    </td> --}}
                                    <td class="whitespace-nowrap px-5 py-4 text-center">
                                        <div class="flex items-center justify-center gap-2">
                                            <!-- Tombol Ubah -->
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                                class="rounded-lg bg-amber-50 px-3 py-1.5 text-xs font-medium text-amber-700 hover:bg-amber-100 transition">
                                                Ubah
                                            </a>

                                            <!-- Tombol Hapus -->
                                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus pengguna {{ $user->name }}?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="rounded-lg bg-rose-50 px-3 py-1.5 text-xs font-medium text-rose-700 hover:bg-rose-100 transition">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>

                </div>

            </section>
        </div>
    </div>
    <script type="module">
        new DataTable('#usersTable', {
            pagingType: 'simple_numbers',
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ user",
                infoEmpty: "Tidak ada data user",
                zeroRecords: "User tidak ditemukan",
            },
            columnDefs: [{
                orderable: false,
                targets: -1
            }]
        });
    </script>
</x-app-layout>
