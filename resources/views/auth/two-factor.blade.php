<x-guest-layout :title="'Verifikasi Dua Langkah'">
    <div class="mb-6 text-center">
        <span class="inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-pine-700 to-glacier-500 text-white shadow-lg">
            <x-outdoor-icon name="perisai" class="h-6 w-6" />
        </span>
        <h1 class="mt-4 font-display text-2xl font-extrabold text-mountain-900 dark:text-white">Masukkan Kode 2FA</h1>
        <p class="mt-1.5 text-sm text-mountain-600 dark:text-mist-300">
            Buka aplikasi authenticator, masukkan 6 digit kode untuk <strong>{{ $email }}</strong>.
        </p>
    </div>

    <form method="POST" action="{{ route('login.two-factor') }}" class="space-y-5">
        @csrf
        <div>
            <x-input-label for="code" :value="'Kode Verifikasi'" />
            <x-text-input id="code" name="code" type="text" inputmode="numeric" autocomplete="one-time-code"
                          class="mt-1.5 block w-full text-center font-mono text-2xl tracking-[0.4em]"
                          placeholder="000000" required maxlength="6" pattern="\d{6}" autofocus />
            <x-input-error class="mt-2" :messages="$errors->get('code')" />
        </div>

        <x-btn type="submit" variant="primary" class="w-full justify-center">
            Verifikasi &amp; Masuk
        </x-btn>

        <div class="text-center text-sm text-mountain-600 dark:text-mist-300">
            <a href="{{ route('login') }}" class="link-forest font-semibold">← Kembali ke login</a>
        </div>
    </form>
</x-guest-layout>
