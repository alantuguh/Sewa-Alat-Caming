<x-panel-layout heading="Backup Database" title="Backup">
    <div class="max-w-3xl">
        <a href="{{ route('admin.system.dashboard') }}" class="link-forest text-sm font-semibold">← Kembali ke sistem</a>

        <div class="glass sheen mt-4 p-5">
            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">Buat Backup Baru</h3>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">
                Database di-dump lewat <code>mysqldump</code>. Mode penuh juga menyertakan file <code>app/</code> &amp; upload.
            </p>

            <form method="POST" action="{{ route('admin.backup.store') }}" class="mt-4 flex flex-wrap gap-3">
                @csrf
                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-white/60 bg-white/50 px-4 py-2.5 text-sm font-semibold dark:border-white/10 dark:bg-white/5">
                    <input type="radio" name="type" value="database" checked class="accent-pine-700"> Hanya database
                </label>
                <label class="flex cursor-pointer items-center gap-2 rounded-xl border border-white/60 bg-white/50 px-4 py-2.5 text-sm font-semibold dark:border-white/10 dark:bg-white/5">
                    <input type="radio" name="type" value="full" class="accent-pine-700"> Penuh (DB + file)
                </label>
                <button type="submit" class="btn btn-primary">Buat Backup</button>
            </form>
        </div>

        <div class="glass sheen mt-5 overflow-hidden">
            <div class="border-b border-white/40 px-5 py-3 dark:border-white/10">
                <h3 class="font-display text-sm font-bold uppercase tracking-wider text-mountain-700 dark:text-mist-200">File Backup</h3>
            </div>
            <ul class="divide-y divide-white/40 dark:divide-white/10">
                @forelse ($files as $file)
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0">
                            <p class="truncate font-mono text-sm font-semibold text-mountain-900 dark:text-white">{{ $file['filename'] }}</p>
                            <p class="text-xs text-mountain-500 dark:text-mist-400">
                                {{ number_format($file['size'] / 1024, 1) }} KB · {{ \Illuminate\Support\Carbon::createFromTimestamp($file['modified'])->translatedFormat('d M Y H:i') }}
                            </p>
                        </div>
                        <form method="POST" action="{{ route('admin.backup.destroy', $file['filename']) }}"
                              onsubmit="return confirm('Hapus file backup ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-xs font-bold uppercase text-rose-600 hover:text-rose-700 dark:text-rose-400">Hapus</button>
                        </form>
                    </li>
                @empty
                    <li class="px-5 py-8 text-center text-sm text-mountain-500 dark:text-mist-400">Belum ada file backup.</li>
                @endforelse
            </ul>
        </div>

        <p class="mt-4 text-xs leading-relaxed text-mountain-500 dark:text-mist-400">
            Backup harian dijalankan otomatis oleh scheduler (<code>php artisan backup:run</code> via <code>schedule:run</code>).
            Simpan file di luar server secara berkala.
        </p>
    </div>
</x-panel-layout>
