<x-guest-layout :title="'Atur Ulang Kata Sandi'" :subtitle="'Bikin kata sandi baru'">
    <h1 class="font-display text-xl font-bold text-mountain-900 dark:text-white">Kata sandi baru</h1>
    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Pilih yang panjang dan mudah diingat ya.</p>

    <form method="POST" action="{{ route('password.store') }}" class="mt-5 space-y-4">
        @csrf

        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email', $request->email)" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Kata Sandi Baru')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password_confirmation" :value="__('Ulangi Kata Sandi Baru')" />
            <x-text-input id="password_confirmation" class="mt-1.5" type="password" name="password_confirmation" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
        </div>

        <div class="flex items-center justify-end pt-1">
            <x-primary-button class="w-full sm:w-auto">
                <x-outdoor-icon name="perisai" class="h-4 w-4" /> Simpan Kata Sandi
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
