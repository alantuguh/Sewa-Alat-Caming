<x-app-layout :title="'Artikel'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-pine-800 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-pine-300">
            <x-outdoor-icon name="bukutamu" class="h-3.5 w-3.5" /> Catatan dari jalur
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Artikel &amp; Panduan</h2>
        <p class="mt-1.5 max-w-xl text-sm text-mountain-600 dark:text-mist-300">Panduan memilih, memakai, dan merawat alat camping — biar perjalananmu aman dan nyaman.</p>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($articles as $article)
                <a href="{{ route('public.article.show', $article) }}" class="glass sheen lift group flex flex-col p-6">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-glacier-400 to-pine-700 text-white shadow-lg">
                        <x-outdoor-icon name="bukutamu" class="h-5 w-5" />
                    </span>
                    <div class="mt-3 flex items-center gap-2 text-xs text-mountain-500 dark:text-mist-400">
                        <x-outdoor-icon name="kalender" class="h-3.5 w-3.5 text-glacier-600 dark:text-glacier-400" />
                        {{ $article->created_at->translatedFormat('d F Y') }}
                    </div>
                    <h3 class="mt-1.5 font-display text-lg font-bold leading-snug text-mountain-900 group-hover:text-pine-700 dark:text-white dark:group-hover:text-glacier-300">{{ $article->title }}</h3>
                    <p class="mt-2 line-clamp-3 text-sm text-mountain-600 dark:text-mist-300">{{ $article->excerpt }}</p>
                    <span class="mt-4 inline-flex items-center gap-1.5 text-sm font-semibold text-pine-700 dark:text-glacier-300">
                        Baca selengkapnya
                        <x-outdoor-icon name="panah" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state title="Belum ada catatan jalur"
                                   message="Artikel panduan sedang disiapkan. Nanti muncul di sini ya."
                                   icon="bukutamu" />
                </div>
            @endforelse
        </div>

        @if (method_exists($articles, 'links'))
            <div class="mt-8">{{ $articles->links() }}</div>
        @endif
    </div>
</x-app-layout>
