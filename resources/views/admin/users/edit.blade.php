    
<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm font-medium text-indigo-600">Manajemen Pengguna</p>
            <h2 class="mt-1 text-xl font-semibold leading-tight text-gray-800">
                Edit Pengguna
            </h2>
        </div>
    </x-slot>

    <div class="min-h-screen bg-gray-50 py-8 sm:py-10">
        <div class="mx-auto max-w-3xl space-y-6 px-4 sm:px-6 lg:px-8">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Edit akun</h3>
                    <p class="mt-1 text-sm text-gray-500">Perbarui informasi akun dan tentukan peran pengguna.</p>
                </div>
                <a href="{{ route('admin.users.index') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                    <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path d="m15 18-6-6 6-6M9 12h12" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                    </svg>
                    Kembali
                </a>
            </div>

            <section class="rounded-xl border border-gray-200 bg-white shadow-xs">
                <form action="{{ route('admin.users.update', $user) }}" method="POST" class="space-y-6 p-5 sm:p-7">
                    @csrf
                    @method('PUT')
                    
                    @if ($errors->any())
                        <div role="alert" class="rounded-lg border border-rose-200 bg-rose-50 p-4 text-sm text-rose-700">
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
                            <label for="name" class="mb-1.5 block text-sm font-medium text-gray-700">Nama lengkap</label>
                            <input id="name" name="name" type="text" value="{{ old('name', $user->name) }}" required maxlength="255"
                                autocomplete="name" autofocus
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: Andi Pratama">
                            @error('name')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="username" class="mb-1.5 block text-sm font-medium text-gray-700">Username</label>
                            <input id="username" name="username" type="text" value="{{ old('username', $user->username) }}" required
                                maxlength="255" autocomplete="username" autocapitalize="none"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Contoh: andi.pratama">
                            <p class="mt-1.5 text-xs text-gray-500">Gunakan huruf kecil, angka, tanda hubung, atau garis bawah.</p>
                            @error('username')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="mb-1.5 block text-sm font-medium text-gray-700">Alamat email</label>
                            <input id="email" name="email" type="email" value="{{ old('email', $user->email) }}" required
                                maxlength="255" autocomplete="email"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="nama@contoh.com">
                            @error('email')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="role" class="mb-1.5 block text-sm font-medium text-gray-700">Peran</label>
                            <select  id="role" name="role" required
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                <option value="" disabled @selected(old('role') === null)>Pilih peran</option>
                                <option value="admin" @selected(old('role') === 'admin')>Admin</option>
                                <option value="kasir" @selected(old('role') === 'kasir')>Kasir</option>
                                <option value="user" @selected(old('role') === 'user')>Pengguna</option>
                            </select>
                            @error('role')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password" class="mb-1.5 block text-sm font-medium text-gray-700">Kata sandi</label>
                            <input id="password" name="password" type="password" autocomplete="new-password"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Buat kata sandi">
                            <p class="mt-1.5 text-xs text-gray-500">Gunakan kata sandi yang kuat dan sulit ditebak.</p>
                            @error('password')
                                <p class="mt-1.5 text-sm text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="mb-1.5 block text-sm font-medium text-gray-700">Konfirmasi kata sandi</label>
                            <input id="password_confirmation" name="password_confirmation" type="password"
                                autocomplete="new-password"
                                class="block w-full rounded-lg border-gray-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                placeholder="Ulangi kata sandi">
                        </div>
                    </div>

                    <div class="flex flex-col-reverse gap-3 border-t border-gray-100 pt-5 sm:flex-row sm:justify-end">
                        <a href="{{ route('admin.users.index') }}"
                            class="inline-flex justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Batal
                        </a>
                        <button type="submit"
                            class="inline-flex justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2">
                            Simpan Pengguna
                        </button>
                    </div>
                </form>
            </section>
        </div>
    </div>
</x-app-layout>