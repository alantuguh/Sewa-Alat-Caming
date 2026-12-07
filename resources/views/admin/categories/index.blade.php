<x-panel-layout heading="Kelola Kategori" :title="'Kelola Kategori'">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Manajemen katalog</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Kategori Alat</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Kelompokkan alat berdasarkan jenisnya, misalnya Tenda, Tidur, atau Masak.</p>
        </div>
        <x-btn :href="route('admin.category.create')" variant="primary">Tambah Kategori</x-btn>
    </div>

    <div class="glass sheen mt-5 overflow-hidden">
        @if ($categories->isEmpty())
            <x-empty-state title="Belum ada kategori" message="Mulai dengan menambahkan kategori pertama untuk mengelompokkan alat." icon="daftar" :href="route('admin.category.create')" label="Tambah Kategori" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Nama Kategori</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Jumlah Alat</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($categories as $category)
                            <tr>
                                <td class="px-5 py-4 font-semibold text-mountain-900 dark:text-white">{{ $category->name }}</td>
                                <td class="px-5 py-4 text-mountain-600 dark:text-mist-300">{{ $category->equipment_count }} alat</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-4">
                                        <a href="{{ route('admin.category.edit', $category) }}" class="link-forest text-sm font-bold">Ubah</a>
                                        <form method="POST" action="{{ route('admin.category.destroy', $category) }}"
                                              onsubmit="return confirm('Hapus kategori {{ $category->name }}?')">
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
                {{ $categories->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
