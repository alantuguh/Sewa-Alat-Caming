<x-app-layout :title="'Tentang Kami'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-dusk-700 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-dusk-300">
            <x-outdoor-icon name="gunung" class="h-3.5 w-3.5" /> Profil Basecamp
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Tentang {{ $siteName }}</h2>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8 space-y-6">
        <div class="glass sheen p-6 wash-glacier">
            <p class="leading-relaxed text-mountain-700 dark:text-mist-200">
                <strong>{{ $siteName }}</strong> adalah basecamp penyewaan alat camping lengkap — tenda, matras, kompor,
                carrier, dan paket camping siap pakai. Pesan online, bayar fleksibel (transfer, tunai, atau simulasi),
                ambil alat di basecamp, dan tinggalkan ulasan setelah petualangan Anda.
            </p>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/60 bg-white/50 p-4 dark:border-white/10 dark:bg-white/5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:text-mist-400">Alat aktif</p>
                    <p class="mt-1 font-display text-2xl font-extrabold text-pine-800 dark:text-glacier-300">{{ $equipmentCount }}</p>
                </div>
                <div class="rounded-2xl border border-white/60 bg-white/50 p-4 dark:border-white/10 dark:bg-white/5">
                    <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-500 dark:text-mist-400">Paket tersedia</p>
                    <p class="mt-1 font-display text-2xl font-extrabold text-pine-800 dark:text-glacier-300">{{ $packageCount }}</p>
                </div>
            </div>
        </div>

        <div class="glass sheen p-6">
            <h3 class="font-display text-lg font-bold text-mountain-900 dark:text-white">Hubungi Kami</h3>
            <dl class="mt-3 space-y-2 text-sm">
                <div class="flex gap-3">
                    <dt class="w-28 shrink-0 font-semibold text-mountain-600 dark:text-mist-400">Email</dt>
                    <dd class="text-mountain-900 dark:text-white">{{ $email }}</dd>
                </div>
                <div class="flex gap-3">
                    <dt class="w-28 shrink-0 font-semibold text-mountain-600 dark:text-mist-400">Telepon</dt>
                    <dd class="text-mountain-900 dark:text-white">{{ $phone }}</dd>
                </div>
                <div class="flex gap-3">
                    <dt class="w-28 shrink-0 font-semibold text-mountain-600 dark:text-mist-400">Alamat</dt>
                    <dd class="text-mountain-900 dark:text-white">{{ $address }}</dd>
                </div>
                <div class="flex gap-3">
                    <dt class="w-28 shrink-0 font-semibold text-mountain-600 dark:text-mist-400">Jam buka</dt>
                    <dd class="text-mountain-900 dark:text-white">{{ $hours }}</dd>
                </div>
            </dl>
        </div>

        <div class="flex flex-wrap gap-3">
            <x-btn href="{{ route('public.catalog') }}" variant="primary">Lihat Katalog</x-btn>
            <x-btn href="{{ route('public.static', 'syarat-ketentuan') }}" variant="secondary">Syarat &amp; Ketentuan</x-btn>
            <x-btn href="{{ route('public.static', 'kebijakan-privasi') }}" variant="secondary">Kebijakan Privasi</x-btn>
        </div>
    </div>
</x-app-layout>
