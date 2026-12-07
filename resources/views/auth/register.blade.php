<x-guest-layout :title="'Daftar'" :subtitle="'Gabung tim basecamp'">
    <h1 class="font-display text-xl font-bold text-mountain-900 dark:text-white">Buat akun pendaki</h1>
    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Gratis, dan alat siap kamu amankan dalam hitungan menit.</p>

    <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <x-input-label for="name" :value="__('Nama')" />
            <x-text-input id="name" class="mt-1.5" type="text" name="name" :value="old('name')" placeholder="Nama lengkap" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" placeholder="kamu@email.com" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Ulangi Kata Sandi')" />
            <x-text-input id="password_confirmation" class="mt-1.5" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-semibold text-pine-700 hover:text-pine-600 dark:text-glacier-300 dark:hover:text-glacier-200"
               href="{{ route('login') }}">
                Sudah punya akun? Masuk
            </a>

            <x-primary-button class="w-full sm:w-auto">
                <x-outdoor-icon name="tenda" class="h-4 w-4" /> {{ __('Daftar') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
