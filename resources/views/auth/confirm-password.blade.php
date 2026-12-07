<x-guest-layout :title="'Konfirmasi Kata Sandi'" :subtitle="'Area aman aplikasi'">
    <h1 class="font-display text-xl font-bold text-mountain-900 dark:text-white">Konfirmasi kata sandi</h1>
    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
        Ini area aman. Sebelum lanjut, ketik ulang kata sandimu dulu ya.
    </p>

    <form method="POST" action="{{ route('password.confirm') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-end pt-1">
            <x-primary-button class="w-full sm:w-auto">
                <x-outdoor-icon name="cek" class="h-4 w-4" /> {{ __('Konfirmasi') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
