<x-panel-layout heading="Kelola Paket" :title="'Kelola Paket'">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Manajemen katalog</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Paket Hemat</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Kumpulkan beberapa alat jadi satu paket dengan tarif harian gabungan.</p>
        </div>
        <x-btn :href="route('admin.package.create')" variant="primary">Tambah Paket</x-btn>
    </div>

    <div class="glass sheen mt-5 overflow-hidden">
        @if ($packages->isEmpty())
            <x-empty-state title="Belum ada paket" message="Susun paket hemat pertamamu dari alat yang sudah ada." icon="carrier" :href="route('admin.package.create')" label="Tambah Paket" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Nama Paket</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Isi Alat</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Tarif / Hari</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($packages as $package)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-mountain-900 dark:text-white">{{ $package->name }}</p>
                                    <p class="mt-0.5 line-clamp-1 max-w-xs text-xs text-mountain-500 dark:text-mist-400">{{ $package->description ?? 'Tanpa deskripsi' }}</p>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex rounded-full bg-glacier-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-glacier-800 ring-1 ring-inset ring-glacier-500/30 dark:bg-glacier-500/15 dark:text-glacier-300 dark:ring-glacier-400/40">
                                        {{ $package->items_count }} alat
                                    </span>
                                </td>
                                <td class="px-5 py-4 font-semibold text-mountain-700 dark:text-mist-200">Rp{{ number_format($package->daily_rate) }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.package.edit', $package) }}" class="link-forest text-sm font-bold">Ubah</a>
                                        <form method="POST" action="{{ route('admin.package.destroy', $package) }}"
                                              onsubmit="return confirm('Hapus paket {{ $package->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-sm font-bold text-rose-600 hover:text-rose-700 dark:text-rose-400 dark:hover:text-rose-300">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="border-t border-white/40 px-5 py-4 dark:border-white/10">
                {{ $packages->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
