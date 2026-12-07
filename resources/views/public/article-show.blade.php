<x-app-layout :title="$article->title">
    <x-slot name="header">
        <div class="flex items-center gap-2 text-xs font-semibold text-mountain-500 dark:text-mist-400">
            <a href="{{ route('public.articles') }}" class="link-forest">Artikel</a>
            <span aria-hidden="true">/</span>
            <span>{{ $article->created_at->translatedFormat('d F Y') }}</span>
        </div>
        <h2 class="mt-2 max-w-3xl font-display text-2xl font-extrabold leading-tight text-mountain-900 sm:text-3xl dark:text-white">{{ $article->title }}</h2>
        <p class="mt-2 flex items-center gap-2 text-sm text-mountain-600 dark:text-mist-300">
            <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-glacier-400 to-pine-600 text-[10px] font-bold text-white">
                {{ strtoupper(substr($article->author->name, 0, 1)) }}
            </span>
            oleh {{ $article->author->name }}
        </p>
    </x-slot>

    <div class="mx-auto max-w-3xl px-4 py-8 sm:px-6">
        <article class="glass sheen p-6 sm:p-9 rich-text max-w-none">
            {!! clean($article->content) !!}
        </article>

        <div class="mt-6 flex items-center justify-between gap-3">
            <x-btn href="{{ route('public.articles') }}" variant="secondary" size="sm">
                <x-outdoor-icon name="panah" class="h-4 w-4 rotate-180" /> Semua artikel
            </x-btn>
            <x-btn href="{{ route('public.catalog') }}" variant="primary" size="sm">
                <x-outdoor-icon name="carrier" class="h-4 w-4" /> Sewa Alat
            </x-btn>
        </div>

        @if ($others->isNotEmpty())
            <section class="mt-10">
                <h3 class="font-display text-lg font-bold text-mountain-900 dark:text-white">Artikel lain</h3>
                <ul class="mt-3 space-y-2.5">
                    @foreach ($others as $other)
                        <li>
                            <a href="{{ route('public.article.show', $other) }}"
                               class="glass lift flex items-center gap-3 px-4 py-3 text-sm font-semibold text-mountain-800 dark:text-mist-100">
                                <x-outdoor-icon name="bukutamu" class="h-4 w-4 shrink-0 text-glacier-600 dark:text-glacier-400" />
                                <span class="min-w-0 flex-1 truncate">{{ $other->title }}</span>
                                <x-outdoor-icon name="panah" class="h-4 w-4 shrink-0 text-mountain-400" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endif
    </div>
</x-app-layout>
