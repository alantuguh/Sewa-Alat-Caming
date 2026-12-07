<x-app-layout :title="'Katalog'">
    <x-slot name="header">
        <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-pine-800 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-pine-300">
            <x-outdoor-icon name="carrier" class="h-3.5 w-3.5" /> {{ $categories->count() }} kategori · siap jalur
        </span>
        <h2 class="mt-3 font-display text-2xl font-extrabold text-mountain-900 sm:text-3xl dark:text-white">Katalog Alat Camping</h2>
        <p class="mt-1.5 max-w-xl text-sm text-mountain-600 dark:text-mist-300">Cek ketersediaan stok untuk rentang tanggal tujuanmu, lalu amankan alatnya sebelum kehabisan.</p>
    </x-slot>

    <div class="mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        {{-- Filter tanggal --}}
        <form method="GET" action="{{ route('public.catalog') }}" class="glass sheen p-4 sm:p-5"
              aria-label="Filter katalog">
            @if (request('category_id'))
                <input type="hidden" name="category_id" value="{{ request('category_id') }}">
            @endif
            <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.6fr_auto] lg:items-end">
                <div>
                    <label for="start_date" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Mulai</label>
                    <input id="start_date" type="date" name="start_date" value="{{ $filters['start_date'] }}" min="{{ now()->toDateString() }}" class="input-glass">
                </div>
                <div>
                    <label for="end_date" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Selesai</label>
                    <input id="end_date" type="date" name="end_date" value="{{ $filters['end_date'] }}" min="{{ now()->toDateString() }}" class="input-glass">
                </div>
                <div class="hidden lg:block">
                    <label for="category_id" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kategori</label>
                    <select id="category_id" name="category_id" class="input-glass">
                        <option value="">Semua kategori</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected($filters['category_id'] == $category->id)>{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="flex gap-2 lg:col-span-4 sm:col-span-2">
                    <x-btn type="submit" variant="primary" class="w-full sm:w-auto">
                        <x-outdoor-icon name="kompas" class="h-5 w-5" /> Cek Stok
                    </x-btn>
                    @if (request()->query())
                        <x-btn href="{{ route('public.catalog') }}" variant="secondary" class="w-full sm:w-auto">Reset</x-btn>
                    @endif
                </div>
            </div>
        </form>

        {{-- Chip kategori --}}
        <div class="mt-5 flex flex-wrap items-center gap-2" role="group" aria-label="Filter kategori cepat">
            @php
                $chipUrl = fn (?int $id) => route('public.catalog', array_merge(request()->query(), ['category_id' => $id]));
                $currentCategory = $filters['category_id'] ? (int) $filters['category_id'] : null;
            @endphp

            <a href="{{ $chipUrl(null) }}" class="chip {{ $currentCategory === null ? 'is-active' : '' }}" aria-pressed="{{ $currentCategory === null ? 'true' : 'false' }}">
                Semua
            </a>
            @foreach ($categories as $category)
                <a href="{{ $chipUrl((int) $category->id) }}"
                   class="chip {{ $currentCategory === (int) $category->id ? 'is-active' : '' }}"
                   aria-pressed="{{ $currentCategory === (int) $category->id ? 'true' : 'false' }}">
                    {{ $category->name }}
                </a>
            @endforeach
        </div>

        {{-- Grid alat --}}
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($equipment as $item)
                @php $available = (int) ($availableStock[$item->id] ?? $item->total_stock); @endphp
                <article class="glass sheen lift flex flex-col overflow-hidden">
                    <x-thumb :category="$item->category->name" :image="$item->image_path" class="h-36 tk-thumb" />

                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-start justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-glacier-700 dark:text-glacier-300">{{ $item->category->name }}</span>
                            <x-badge-stock :available="$available" :total="$item->total_stock" />
                        </div>

                        <h3 class="mt-1.5 font-display font-bold leading-snug text-mountain-900 dark:text-white">{{ $item->name }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-sm text-mountain-600 dark:text-mist-300">{{ Str::limit($item->description, 80) }}</p>

                        <div class="grow"></div>

                        <div class="mt-4 flex items-center justify-between gap-3 border-t border-white/50 pt-3 tk-price-row dark:border-white/10">
                            <p class="font-display font-extrabold text-pine-700 dark:text-glacier-300">
                                Rp{{ number_format($item->daily_rate) }}
                                <span class="text-xs font-medium text-mountain-500 dark:text-mist-400">/hari</span>
                            </p>

                            @if ($available > 0)
                                <x-btn href="{{ auth()->check() ? route('user.reservation.form', ['alat' => $item->id]) : route('login') }}" variant="primary" size="sm">
                                    {{ auth()->check() ? 'Sewa' : 'Masuk untuk menyewa' }}
                                </x-btn>
                            @else
                                <span class="btn btn-secondary cursor-not-allowed opacity-60" aria-disabled="true">Stok habis</span>
                            @endif
                        </div>
                    </div>
                </article>
            @empty
                <div class="sm:col-span-2 lg:col-span-3">
                    <x-empty-state
                        title="Jalur ini sepi, belum ada alat"
                        message="Belum ada peralatan untuk kategori atau tanggal ini. Coba ganti chip kategori atau longgarkan tanggalnya."
                        icon="kompas"
                        :href="route('public.catalog')"
                        label="Lihat semua alat" />
                </div>
            @endforelse
        </div>

        @if (method_exists($equipment, 'links'))
            <div class="mt-8">
                {{ $equipment->links() }}
            </div>
        @endif
    </div>
</x-app-layout>
