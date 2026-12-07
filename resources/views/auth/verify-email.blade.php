<x-guest-layout :title="'Verifikasi Email'" :subtitle="'Satu langkah lagi'">
    <h1 class="font-display text-xl font-bold text-mountain-900 dark:text-white">Verifikasi emailmu</h1>
    <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
        Sebelum mulai, klik tautan yang baru kami kirim ke emailmu. Kalau belum masuk, kirim ulang di bawah.
    </p>

    @if (session('status') == 'verification-link-sent')
        <div class="glass mt-4 flex items-start gap-2 rounded-xl px-4 py-3 text-sm font-medium text-pine-700 ring-1 ring-inset ring-pine-500/30 dark:text-pine-300 dark:ring-pine-400/40">
            <x-outdoor-icon name="cek" class="mt-0.5 h-4 w-4 shrink-0" />
            Tautan verifikasi baru sudah dikirim ke email yang kamu daftarkan.
        </div>
    @endif

    <div class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf
            <x-primary-button>
                <x-outdoor-icon name="lampu" class="h-4 w-4" /> Kirim Ulang Email
            </x-primary-button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="text-sm font-semibold text-mountain-600 hover:text-mountain-900 dark:text-mist-300 dark:hover:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glacier-500">
                Keluar
            </button>
        </form>
    </div>
</x-guest-layout>
