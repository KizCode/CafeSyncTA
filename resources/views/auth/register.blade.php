<x-guest-layout>
    <div class="mb-6 text-center">
        <h1 class="mb-1 text-2xl font-bold text-gray-900">{{ __('Create your account') }}</h1>
        <p class="text-sm text-gray-500">{{ __('Sign up to get started.') }}</p>
    </div>

    <form method="POST" action="{{ route('register') }}" class="flex flex-col gap-5">
        @csrf

        <div class="space-y-2">
            <label for="name" class="block text-sm font-medium text-gray-700">{{ __('Name') }}</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}"
                placeholder="{{ __('Your name') }}" autocomplete="name" required autofocus
                aria-invalid="{{ $errors->has('name') ? 'true' : 'false' }}"
                class="block w-full rounded-lg border-gray-300 px-3 py-3 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="space-y-2">
            <label for="username" class="block text-sm font-medium text-gray-700">{{ __('Username') }}</label>
            <input id="username" name="username" type="text" value="{{ old('username') }}"
                placeholder="{{ __('Your username') }}" autocomplete="username" required autofocus
                aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                class="block w-full rounded-lg border-gray-300 px-3 py-3 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500" />
            <x-input-error :messages="$errors->get('name')" />
        </div>

        <div class="space-y-2">
            <label for="email" class="block text-sm font-medium text-gray-700">{{ __('Email') }}</label>
            <div class="relative">
                <svg class="pointer-events-none absolute start-3 top-1/2 size-5 -translate-y-1/2 text-gray-400"
                    xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="1.8" aria-hidden="true">
                    <rect x="3" y="5" width="18" height="14" rx="2" />
                    <path d="m3 7 9 6 9-6" />
                </svg>
                <input id="email" name="email" type="email" value="{{ old('email') }}"
                    placeholder="you@example.com" autocomplete="email" required
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    class="block w-full rounded-lg border-gray-300 py-3 ps-10 pe-3 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500" />
            </div>
            <x-input-error :messages="$errors->get('email')" />
        </div>

        <div class="space-y-2" x-data="{ showPassword: false }">
            <label for="password" class="block text-sm font-medium text-gray-700">{{ __('Password') }}</label>
            <div class="relative">
                <input id="password" name="password" x-bind:type="showPassword ? 'text' : 'password'"
                    autocomplete="new-password" required
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    class="block w-full rounded-lg border-gray-300 py-3 ps-3 pe-12 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500"
                    placeholder="{{ __('Create a password') }}" />
                <button type="button" x-on:click="showPassword = !showPassword"
                    aria-label="{{ __('Toggle password visibility') }}" x-bind:aria-pressed="showPassword"
                    class="absolute inset-y-0 end-0 flex items-center px-3 text-gray-400 transition hover:text-gray-600 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-500">
                    <svg class="size-5" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none"
                        stroke="currentColor" stroke-width="1.8" aria-hidden="true">
                        <path d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6Z" />
                        <circle cx="12" cy="12" r="2.5" />
                        <path x-show="!showPassword" d="m3 3 18 18" />
                    </svg>
                </button>
            </div>
            <x-input-error :messages="$errors->get('password')" />
        </div>

        <div class="space-y-2">
            <label for="password_confirmation"
                class="block text-sm font-medium text-gray-700">{{ __('Confirm Password') }}</label>
            <input id="password_confirmation" name="password_confirmation" type="password" autocomplete="new-password"
                required aria-invalid="{{ $errors->has('password_confirmation') ? 'true' : 'false' }}"
                class="block w-full rounded-lg border-gray-300 px-3 py-3 text-gray-900 shadow-sm placeholder:text-gray-400 focus:border-indigo-500 focus:ring-indigo-500"
                placeholder="{{ __('Re-enter your password') }}" />
            <x-input-error :messages="$errors->get('password_confirmation')" />
        </div>

        <button type="submit"
            class="w-full rounded-lg bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-indigo-700 focus:outline-none focus-visible:ring-2 focus-visible:ring-indigo-600 focus-visible:ring-offset-2">
            {{ __('Sign up') }}
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        {{ __('Already have an account?') }}
        <a href="{{ route('login') }}"
            class="font-medium text-indigo-600 transition hover:text-indigo-700 hover:underline">
            {{ __('Sign in') }}
        </a>
    </p>
</x-guest-layout>
