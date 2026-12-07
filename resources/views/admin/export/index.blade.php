<x-panel-layout heading="Ekspor Data" title="Ekspor Data">
    <div class="mb-5">
        <a href="{{ route('admin.dashboard') }}" class="link-forest text-sm font-semibold">← Kembali ke dashboard</a>
    </div>

    <div class="max-w-3xl">
        <div class="glass sheen p-6">
            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Filter Rentang Tanggal</h3>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
                Berlaku untuk ekspor reservasi (CSV &amp; PDF). Kosongkan untuk seluruh data. CSV memakai UTF-8 BOM agar aman di Excel.
            </p>

            <form method="GET" action="{{ route('admin.export.index') }}" class="mt-4 flex flex-wrap items-end gap-3">
                <div>
                    <label class="form-label">Dari</label>
                    <input type="date" name="from" value="{{ $from }}" class="field">
                </div>
                <div>
                    <label class="form-label">Sampai</label>
                    <input type="date" name="to" value="{{ $to }}" class="field">
                </div>
                <button type="submit" class="btn btn-secondary btn-sm">Terapkan</button>
            </form>

            <div class="mt-6 grid gap-4 sm:grid-cols-2">
                <div class="rounded-2xl border border-white/60 bg-white/50 p-5 dark:border-white/10 dark:bg-white/5">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-pine-600/10 text-pine-700 dark:bg-pine-400/15 dark:text-pine-300">
                        <x-outdoor-icon name="daftar" class="h-5 w-5" />
                    </span>
                    <h4 class="mt-3 font-display text-sm font-bold text-mountain-900 dark:text-white">Reservasi (CSV)</h4>
                    <p class="mt-1 text-xs leading-relaxed text-mountain-600 dark:text-mist-300">
                        Kode, peminjam, periode sewa, status, total sewa, dan deposit.
                    </p>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <x-btn :href="route('admin.export.bookings', array_filter(['from' => $from, 'to' => $to]))" variant="primary" size="sm">
                            Unduh CSV Reservasi
                        </x-btn>
                        <x-btn :href="route('admin.export.bookings.pdf', array_filter(['from' => $from, 'to' => $to]))" variant="secondary" size="sm">
                            Unduh PDF
                        </x-btn>
                    </div>
                </div>

                <div class="rounded-2xl border border-white/60 bg-white/50 p-5 dark:border-white/10 dark:bg-white/5">
                    <span class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-dusk-600/10 text-dusk-700 dark:bg-dusk-400/15 dark:text-dusk-300">
                        <x-outdoor-icon name="grup" class="h-5 w-5" />
                    </span>
                    <h4 class="mt-3 font-display text-sm font-bold text-mountain-900 dark:text-white">Pengguna (CSV)</h4>
                    <p class="mt-1 text-xs leading-relaxed text-mountain-600 dark:text-mist-300">
                        Nama, email, telepon, role, status akun, dan tanggal registrasi.
                    </p>
                    <div class="mt-4">
                        <x-btn :href="route('admin.export.users')" variant="secondary" size="sm">
                            Unduh CSV Pengguna
                        </x-btn>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-panel-layout>
