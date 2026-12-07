<x-guest-layout :title="'Masuk'" :subtitle="'Masuk ke basecamp'">
    <h1 class="font-display text-xl font-bold text-mountain-900 dark:text-white">Selamat datang kembali</h1>
    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Masuk dulu ya, lalu lanjutkan rencana pendakianmu.</p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('login') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" placeholder="kamu@email.com" required autofocus autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div>
            <x-input-label for="password" :value="__('Kata Sandi')" />
            <x-text-input id="password" class="mt-1.5" type="password" name="password" required autocomplete="current-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
        </div>

        <label for="remember_me" class="flex items-center gap-2 text-sm text-mountain-600 dark:text-mist-300">
            <input id="remember_me" type="checkbox" name="remember"
                   class="rounded border-white/60 bg-white/60 text-pine-600 shadow-sm focus:ring-glacier-400 dark:border-white/20 dark:bg-white/10">
            {{ __('Ingat saya') }}
        </label>

        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
            @if (Route::has('password.request'))
                <a class="text-sm font-semibold text-pine-700 hover:text-pine-600 dark:text-glacier-300 dark:hover:text-glacier-200"
                   href="{{ route('password.request') }}">
                    Lupa kata sandi?
                </a>
            @endif

            <x-primary-button class="w-full sm:w-auto">
                <x-outdoor-icon name="kompas" class="h-4 w-4" /> {{ __('Masuk') }}
            </x-primary-button>
        </div>
    </form>

    <p class="mt-6 border-t border-white/50 pt-4 text-center text-sm text-mountain-600 dark:border-white/10 dark:text-mist-300">
        Belum punya akun?
        <a href="{{ route('register') }}" class="font-bold text-pine-700 hover:underline dark:text-glacier-300">Daftar</a>
    </p>
</x-guest-layout>
