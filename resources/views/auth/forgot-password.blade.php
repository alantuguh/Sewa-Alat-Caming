<x-guest-layout :title="'Lupa Kata Sandi'" :subtitle="'Tak masalah, jalur pulang selalu ada'">
    <h1 class="font-display text-xl font-bold text-mountain-900 dark:text-white">Atur ulang kata sandi</h1>
    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
        Tinggal isi email — kami kirimkan tautan untuk memilih kata sandi baru.
    </p>

    <x-auth-session-status class="mt-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}" class="mt-5 space-y-4">
        @csrf

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="mt-1.5" type="email" name="email" :value="old('email')" placeholder="kamu@email.com" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
        </div>

        <div class="flex flex-col gap-3 pt-1 sm:flex-row sm:items-center sm:justify-between">
            <a class="text-sm font-semibold text-pine-700 hover:text-pine-600 dark:text-glacier-300 dark:hover:text-glacier-200" href="{{ route('login') }}">
                ← Kembali ke masuk
            </a>
            <x-primary-button class="w-full sm:w-auto">
                <x-outdoor-icon name="lampu" class="h-4 w-4" /> Kirim Tautan
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
