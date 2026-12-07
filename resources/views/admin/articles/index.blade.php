<x-panel-layout heading="Kelola Artikel" :title="'Kelola Artikel'">
    <div class="flex flex-wrap items-end justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-[0.16em] text-dusk-600 dark:text-dusk-400">Manajemen konten</p>
            <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 dark:text-white">Artikel Jalur</h2>
            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">Tulis tips, panduan, dan cerita yang tampil di halaman publik.</p>
        </div>
        <x-btn :href="route('admin.article.create')" variant="primary">Tulis Artikel</x-btn>
    </div>

    <form method="GET" action="{{ route('admin.article.index') }}" class="glass mt-5 flex flex-wrap items-end gap-3 p-4">
        <div class="min-w-[14rem] flex-1">
            <x-input-label for="q" :value="'Cari judul'" />
            <x-text-input id="q" name="q" type="search" class="mt-1.5 block w-full" :value="$q" placeholder="mis. tips memilih tenda" />
        </div>
        <div class="flex gap-2">
            <x-btn type="submit" variant="pine" size="sm">Cari</x-btn>
            <x-btn :href="route('admin.article.index')" variant="ghost" size="sm">Reset</x-btn>
        </div>
    </form>

    <div class="glass sheen mt-4 overflow-hidden">
        @if ($articles->isEmpty())
            <x-empty-state title="Belum ada artikel" message="Bagikan tips jalur pertamamu untuk calon peminjam." icon="bukutamu" :href="route('admin.article.create')" label="Tulis Artikel" />
        @else
            <div class="overflow-x-auto">
                <table class="zebra w-full text-left text-sm">
                    <thead>
                        <tr>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Judul</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Penulis</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3.5 text-[11px] font-bold uppercase tracking-wider">Dibuat</th>
                            <th class="px-5 py-3.5 text-right text-[11px] font-bold uppercase tracking-wider">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($articles as $article)
                            <tr>
                                <td class="px-5 py-4">
                                    <p class="font-semibold text-mountain-900 dark:text-white">{{ $article->title }}</p>
                                    <p class="mt-0.5 text-xs text-mountain-500 dark:text-mist-400">/{{ $article->slug }}</p>
                                </td>
                                <td class="px-5 py-4 text-mountain-600 dark:text-mist-300">{{ $article->author?->name ?? '-' }}</td>
                                <td class="px-5 py-4">
                                    @if ($article->is_published)
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-pine-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-pine-800 ring-1 ring-inset ring-pine-500/30 dark:bg-pine-500/15 dark:text-pine-300 dark:ring-pine-400/40">
                                            <x-outdoor-icon name="cek" class="h-3.5 w-3.5" :stroke-width="2.4" /> Terbit
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-dusk-100 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-dusk-800 ring-1 ring-inset ring-dusk-500/30 dark:bg-dusk-500/15 dark:text-dusk-300 dark:ring-dusk-400/40">
                                            <x-outdoor-icon name="lampu" class="h-3.5 w-3.5" :stroke-width="2.4" /> Draf
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-mountain-600 dark:text-mist-300">{{ $article->created_at->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-4">
                                        @if ($article->is_published)
                                            <a href="{{ route('public.article.show', $article->slug) }}" target="_blank" class="text-sm font-bold text-glacier-700 hover:text-glacier-800 dark:text-glacier-400 dark:hover:text-glacier-300">Lihat</a>
                                        @endif
                                        <a href="{{ route('admin.article.edit', $article) }}" class="link-forest text-sm font-bold">Ubah</a>
                                        <form method="POST" action="{{ route('admin.article.destroy', $article) }}"
                                              onsubmit="return confirm('Hapus artikel {{ $article->title }}?')">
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
                {{ $articles->links() }}
            </div>
        @endif
    </div>
</x-panel-layout>
