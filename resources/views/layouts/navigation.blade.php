<div class="lg:w-64 lg:shrink-0">
    <button x-show="sidebarOpen" x-transition.opacity style="display: none" type="button"
        class="fixed inset-0 z-40 bg-gray-950/40 lg:hidden" aria-label="{{ __('Close navigation') }}"
        @click="sidebarOpen = false"></button>

    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col border-r border-gray-200 bg-white transition-transform duration-200 ease-in-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0"
        aria-label="{{ __('Main navigation') }}">
        <div class="flex h-16 shrink-0 items-center justify-between border-b border-gray-100 px-5">
            <a href="{{ route('dashboard') }}"
                class="flex items-center gap-3 rounded-md focus:outline-none focus:ring-2 focus:ring-indigo-500">
                <x-application-logo class="size-8 fill-current text-indigo-600" />
                <span class="text-lg font-semibold tracking-tight text-gray-900">CafeSync</span>
            </a>
            <button type="button"
                class="rounded-lg p-2 text-gray-500 hover:bg-gray-100 hover:text-gray-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 lg:hidden"
                aria-label="{{ __('Close navigation') }}" @click="sidebarOpen = false">
                <svg class="size-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                    <path d="m6 6 12 12M18 6 6 18" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" />
                </svg>
            </button>
        </div>

        <nav class="flex-1 overflow-y-auto px-3 py-6">
            <p class="px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ __('Workspace') }}</p>
            <div class="mt-3 space-y-1">
                <a href="{{ route('dashboard') }}" @if (request()->routeIs('dashboard')) aria-current="page" @endif
                    @click="sidebarOpen = false" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('dashboard'),
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs(
                            'dashboard'),
                    ])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path d="M3 10.5 12 3l9 7.5M5.5 9v11h13V9M9 20v-6h6v6" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    <span>{{ __('Dashboard') }}</span>
                </a>
            </div>

            {{-- <div class="mt-3 space-y-1">
                <a href="{{ route('cashier.index') }}" @if (request()->routeIs('cashier.*')) aria-current="page" @endif
                    @click="sidebarOpen = false" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('cashier.*'),
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs(
                            'cashier.*'),
                    ])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path d="M3 4h18v16H3zM7 8h10M7 12h4m-4 4h10m3-8-3 3" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    <span>{{ __('Kasir') }}</span>
                </a>
            </div> --}}

            <div class="mt-3 space-y-1">
                <a href="{{ route('admin.users.index') }}" @if (request()->routeIs('admin.users.*')) aria-current="page" @endif
                    @click="sidebarOpen = false" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('admin.users.*'),
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs(
                            'admin.users.*'),
                    ])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                    </svg>
                    <span>{{ __('Pengguna') }}</span>
                </a>
            </div>
            
            <div class="mt-3 space-y-1">
                <a href="{{ route('admin.bahanbaku.index') }}" @if (request()->routeIs('admin.bahanbaku.*')) aria-current="page" @endif
                    @click="sidebarOpen = false" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('admin.bahanbaku.*'),
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs(
                            'admin.bahanbaku.*'),
                    ])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="M4 20h16M6.5 20V8l5.5-4 5.5 4v12M9 10h.01M15 10h.01M9 14h.01M15 14h.01M10 20v-3h4v3" />
                    </svg>
                    <span>{{ __('Bahan Baku') }}</span>
                </a>
            </div>
            
            <div class="mt-3 space-y-1">
                <a href="{{ route('admin.products.index') }}" @if (request()->routeIs('admin.products.*')) aria-current="page" @endif
                    @click="sidebarOpen = false" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('admin.products.*'),
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs(
                            'admin.products.*'),
                    ])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                            d="m3.75 7.5 8.25-4.5 8.25 4.5M4.5 8.25v10.5l7.5 4.125 7.5-4.125V8.25M12 12l8.25-4.5M12 12 3.75 7.5M12 12v10.5" />
                    </svg>
                    <span>{{ __('Produk') }}</span>
                </a>
            </div>


            <p class="mt-8 px-3 text-xs font-semibold uppercase tracking-wider text-gray-400">{{ __('Account') }}</p>
            <div class="mt-3 space-y-1">
                <a href="{{ route('profile.edit') }}" @if (request()->routeIs('profile.*')) aria-current="page" @endif
                    @click="sidebarOpen = false" @class([
                        'flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium transition',
                        'bg-indigo-50 text-indigo-700' => request()->routeIs('profile.*'),
                        'text-gray-600 hover:bg-gray-50 hover:text-gray-900' => !request()->routeIs(
                            'profile.*'),
                    ])>
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path d="M20 21a8 8 0 0 0-16 0M12 13a5 5 0 1 0 0-10 5 5 0 0 0 0 10Z" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    <span>{{ __('Profile') }}</span>
                </a>
            </div>
        </nav>


        <div class="border-t border-gray-100 p-4">
            <div class="mb-3 min-w-0">
                <p class="truncate text-sm font-medium text-gray-900">{{ Auth::user()->name }}</p>
                <p class="truncate text-xs text-gray-500">{{ Auth::user()->email }}</p>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-indigo-500">
                    <svg class="size-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        aria-hidden="true">
                        <path d="M10 17l5-5-5-5M15 12H3m9-9h6a3 3 0 0 1 3 3v12a3 3 0 0 1-3 3h-6" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="1.8" />
                    </svg>
                    <span>{{ __('Log Out') }}</span>
                </button>
            </form>
        </div>
    </aside>
</div>
