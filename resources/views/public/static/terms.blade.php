<x-app-layout :title="'Syarat & Ketentuan'">
    <x-slot name="header">
        <h2 class="font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Syarat &amp; Ketentuan</h2>
        <p class="mt-1.5 text-sm text-mountain-600 dark:text-mist-300">Terakhir diperbarui {{ now()->translatedFormat('d M Y') }}</p>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-6 sm:px-6 lg:px-8 space-y-5 text-sm leading-relaxed text-mountain-700 dark:text-mist-200">
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">1. Pemesanan</h3>
            <p class="mt-2">Reservasi dianggap valid setelah pembayaran terverifikasi (transfer/tunai) atau lunas (simulasi). Kode booking wajib ditunjukkan saat pengambilan alat.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">2. Pembayaran &amp; Pengembalian</h3>
            <p class="mt-2">Deposit dikembalikan setelah alat dicek dalam kondisi baik. Kerusakan/kehilangan dikenakan biaya penggantian sesuai nilai alat. Pembatalan mengikuti batas H-2 dengan persentase refund yang ditentukan basecamp.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">3. Penggunaan Alat</h3>
            <p class="mt-2">Penyewa bertanggung jawab penuh atas alat selama masa sewa. Dilarang menyewakan ulang, memodifikasi, atau membawa alat ke luar wilayah tanpa izin tertulis.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">4. Akun Pengguna</h3>
            <p class="mt-2">Pengguna bertanggung jawab menjaga kerahasiaan kata sandi dan kode 2FA. Aktivitas yang dilakukan melalui akun dianggap sah atas nama pemilik akun.</p>
        </section>
        <section class="glass sheen p-5">
            <h3 class="font-display font-bold text-mountain-900 dark:text-white">5. Perubahan Ketentuan</h3>
            <p class="mt-2">Basecamp dapat memperbarui syarat ini sewaktu-waktu. Perubahan berlaku setelah dipublikasikan di halaman ini.</p>
        </section>
    </div>
</x-app-layout>
