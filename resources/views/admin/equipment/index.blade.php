<x-panel-layout heading="Kelola Alat" :title="'Kelola Alat'">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Manajemen katalog</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Alat Camping</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Atur nama, stok, tarif harian, deposit, dan status tiap alat.</p>
        </div>
        <x-btn :href="route('admin.equipment.create')" variant="primary">Tambah Alat</x-btn>
    </div>

    <form method="GET" action="{{ route('admin.equipment.index') }}" class="glass mt-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[12rem] flex-1">
            <x-input-label for="q" :value="'Cari nama alat'" />
            <x-text-input id="q" name="q" type="search" class="mt-1.5 block w-full" :value="$filters['q']" placeholder="mis. Tenda 4P" />
        </div>
        <div class="min-w-[11rem]">
            <x-input-label for="category_id" :value="'Kategori'" />
            <select id="category_id" name="category_id" class="input-glass mt-1.5 w-full">
                <option value="">Semua kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $filters['category_id'] === (string) $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex gap-2">
            <x-btn type="submit" variant="pine" size="sm">Terapkan</x-btn>
            <x-btn :href="route('admin.equipment.index')" variant="ghost" size="sm">Reset</x-btn>
        </div>
    </form>

    <div class="glass sheen mt-4 overflow-hidden">
        @if ($equipment->isEmpty())
            <x-empty-state title="Alat belum ditemukan" message="Coba ubah filternya, atau tambah alat baru ke katalog." icon="carrier" :href="route('admin.equipment.create')" label="Tambah Alat" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Alat</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Stok</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Harga / Hari</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Deposit</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($equipment as $item)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-mountain-900 dark:text-white">{{ $item->name }}</p>
                                    <p class="mt-0.5 text-xs text-mountain-500 dark:text-mist-400">{{ $item->category?->name ?? '-' }}</p>
                                </td>
                                <td class="px-5 py-4 font-semibold text-mountain-700 dark:text-mist-200">{{ $item->total_stock }}</td>
                                <td class="px-5 py-4 font-semibold text-mountain-700 dark:text-mist-200">Rp{{ number_format($item->daily_rate) }}</td>
                                <td class="px-5 py-4 text-mountain-600 dark:text-mist-300">Rp{{ number_format($item->deposit_amount) }}</td>
                                <td class="px-5 py-4">
                                    @if ($item->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-pine-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-pine-800 ring-1 ring-inset ring-pine-500/30 dark:bg-pine-500/15 dark:text-pine-300 dark:ring-pine-400/40">
                                            <x-outdoor-icon name="cek" class="h-3.5 w-3.5" :stroke-width="2.4" /> Aktif
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-mountain-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-mountain-700 ring-1 ring-inset ring-mountain-400/40 dark:bg-white/10 dark:text-mist-300 dark:ring-white/15">
                                            <x-outdoor-icon name="keluar" class="h-3.5 w-3.5" :stroke-width="2.4" /> Nonaktif
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.equipment.edit', $item) }}" class="link-forest text-sm font-bold">Ubah</a>
                                        <form method="POST" action="{{ route('admin.equipment.destroy', $item) }}"
                                              onsubmit="return confirm('Hapus alat {{ $item->name }} dari katalog?')">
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
                {{ $equipment->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
