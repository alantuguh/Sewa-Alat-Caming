<x-app-layout :title="'Kebijakan Privasi'">
    <x-slot name="header">
        <h2 class="font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Kebijakan Privasi</h2>
        <p class="mt-1.5 text-sm text-mountain-600 dark:text-mist-300">Terakhir diperbarui {{ now()->translatedFormat('d M Y') }}</p>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8 space-y-5 text-sm leading-relaxed text-mountain-700 dark:text-mist-200">
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">1. Data yang Kami Kumpulkan</h3>
            <p class="mt-2">Nama, email, nomor telepon, detail kontak reservasi, bukti pembayaran, serta data penggunaan layanan (riwayat sewa, ulasan). Kami tidak menyimpan nomor kartu — pembayaran transfer dilakukan di luar platform.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">2. Tujuan Penggunaan</h3>
            <p class="mt-2">Memproses reservasi &amp; pembayaran, verifikasi identitas, mengirim notifikasi status booking, keamanan akun (termasuk 2FA), serta perbaikan layanan.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">3. Berbagi Data</h3>
            <p class="mt-2">Data tidak dijual. Dibagikan hanya kepada staf basecamp yang membutuhkannya untuk memproses pesanan Anda, atau bila diwajibkan hukum.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">4. Keamanan</h3>
            <p class="mt-2">Kata sandi di-hash, data sensitif dienkripsi, dan aktivitas admin dicatat pada log sistem. Aktifkan 2FA untuk perlindungan ekstra.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">5. Hak Anda</h3>
            <p class="mt-2">Anda dapat meminta akses, koreksi, atau penghapusan data pribadi melalui email basecamp. Beberapa data mungkin disimpan lebih lama demi kepatuhan hukum.</p>
        </section>
    </div>
</x-app-layout>
