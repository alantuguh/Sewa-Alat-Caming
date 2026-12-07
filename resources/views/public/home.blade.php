<x-app-layout :title="'Beranda'">
    {{-- ====================== HERO ====================== --}}
    <section class="tk-hero relative overflow-hidden pb-40 pt-10 sm:pt-14 lg:pb-48 lg:pt-16">
        <div class="tk-hero-bg" aria-hidden="true" style="background-image: url('{{ asset('images/hero-camp.jpg') }}')"></div>
        <x-mountain-bg variant="hero" class="-z-10 tk-hero-silhouette" />

        <div class="relative z-10 mx-auto grid max-w-7xl gap-10 px-4 sm:px-6 lg:grid-cols-2 lg:items-center lg:px-8">
            <div class="tk-hero-copy">
                <span class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3.5 py-1.5 text-xs font-bold uppercase tracking-wider text-pine-800 backdrop-blur-md dark:border-white/15 dark:bg-white/10 dark:text-pine-300">
                    <x-outdoor-icon name="puncak" class="h-3.5 w-3.5" /> Basecamp sewa alat petualangan
                </span>

                <h1 class="mt-5 font-display text-4xl font-extrabold leading-[1.06] tracking-tight text-mountain-900 sm:text-5xl lg:text-[3.4rem] dark:text-white">
                    Jelajahi alam
                    <span class="bg-gradient-to-r from-pine-600 via-pine-500 to-glacier-500 bg-clip-text text-transparent">tanpa ribet</span>
                    — sewa alat camping di TendaKu
                </h1>

                <p class="mt-5 max-w-xl text-base leading-relaxed text-mountain-700 sm:text-lg dark:text-mist-300">
                    Tenda, sleeping bag, lampu sampai kompor — semua terawat dalam kondisi siap jalur.
                    Reservasi online, ambil di basecamp, kembalikan setelah petualanganmu selesai.
                </p>

                <div class="mt-7 flex flex-wrap gap-3">
                    <x-btn href="{{ route('public.catalog') }}" variant="primary" size="lg">
                        <x-outdoor-icon name="carrier" class="h-5 w-5" /> Lihat Katalog
                    </x-btn>
                    <x-btn href="#form-cepat" variant="secondary" size="lg">
                        <x-outdoor-icon name="kompas" class="h-5 w-5" /> Cek Reservasi
                    </x-btn>
                </div>

                <dl class="mt-9 grid max-w-lg grid-cols-3 gap-3">
                    @foreach ([
                        ['value' => $categories->count(), 'label' => 'Kategori alat'],
                        ['value' => $categories->sum('equipment_count'), 'label' => 'Item siap sewa'],
                        ['value' => $packages->count(), 'label' => 'Paket hemat'],
                    ] as ['value' => $value, 'label' => $label])
                        <div class="glass px-3 py-2.5 text-center">
                            <dt class="font-display text-xl font-extrabold text-pine-700 dark:text-glacier-300">{{ $value }}</dt>
                            <dd class="text-[11px] font-semibold uppercase tracking-wider text-mountain-600 dark:text-mist-400">{{ $label }}</dd>
                        </div>
                    @endforeach
                </dl>
            </div>

            {{-- Kartu melayang preview kategori --}}
            <div class="relative hidden h-full min-h-[22rem] lg:block" aria-hidden="true">
                <div class="glass sheen lift absolute left-0 top-6 w-60 animate-float-slow p-5">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-pine-600 to-glacier-500 text-white shadow-lg">
                        <x-outdoor-icon name="tenda" class="h-6 w-6" />
                    </span>
                    <p class="mt-3 font-display font-bold text-mountain-900 dark:text-white">Tenda &amp; Shelter</p>
                    <p class="text-sm text-mountain-600 dark:text-mist-300">Dari 2P sampai 6P, siap hujan</p>
                </div>

                <div class="glass sheen lift absolute right-4 top-0 w-52 p-5" style="animation-delay: 1.2s">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-dusk-500 to-dusk-400 text-mountain-900 shadow-lg">
                        <x-outdoor-icon name="api" class="h-6 w-6" />
                    </span>
                    <p class="mt-3 font-display font-bold text-mountain-900 dark:text-white">Api Unggun?</p>
                    <p class="text-sm text-mountain-600 dark:text-mist-300">Kompor &amp; perabot siap hidupkan basecamp</p>
                </div>

                <div class="glass sheen lift absolute bottom-4 right-10 w-64 p-5" style="animation-delay: .6s">
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-glacier-400 to-glacier-600 text-white shadow-lg">
                        <x-outdoor-icon name="kompas" class="h-6 w-6" />
                    </span>
                    <p class="mt-3 font-display font-bold text-mountain-900 dark:text-white">Reservasi online</p>
                    <p class="text-sm text-mountain-600 dark:text-mist-300">Cek stok &amp; harga otomatis sebelum berangkat</p>
                </div>
            </div>
        </div>

        {{-- ====================== FORM CEPAT (PANEL KACA) ====================== --}}
        <div id="form-cepat" class="relative z-10 mx-auto mt-12 max-w-5xl px-4 sm:px-6 lg:px-8">
            <form method="GET" action="{{ route('public.catalog') }}"
                  class="glass sheen p-4 shadow-glass-lg sm:p-5"
                  aria-label="Pencarian cepat alat camping">
                <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1.4fr_auto] lg:items-end">
                    <div>
                        <label for="q-start" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Tanggal mulai</label>
                        <input id="q-start" type="date" name="start_date" min="{{ now()->toDateString() }}"
                               class="input-glass" placeholder="Pilih tanggal">
                    </div>
                    <div>
                        <label for="q-end" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Tanggal selesai</label>
                        <input id="q-end" type="date" name="end_date" min="{{ now()->toDateString() }}" class="input-glass">
                    </div>
                    <div>
                        <label for="q-category" class="mb-1.5 block text-xs font-bold uppercase tracking-wider text-mountain-600 dark:text-mist-400">Kategori</label>
                        <select id="q-category" name="category_id" class="input-glass">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->name }} ({{ $category->equipment_count }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex flex-col gap-2 sm:flex-row lg:col-span-2 sm:col-span-2">
                        <x-btn type="submit" variant="primary" class="w-full sm:w-auto">
                            <x-outdoor-icon name="cek" class="h-5 w-5" /> Cari Alat
                        </x-btn>
                        <x-btn href="#" variant="secondary" class="w-full sm:w-auto">
                            <x-outdoor-icon name="qr" class="h-5 w-5" /> Cek Reservasi
                        </x-btn>
                    </div>
                </div>
            </form>
        </div>
    </section>

    {{-- ====================== CARA RESERVASI ====================== --}}
    <section class="tk-section tk-cream mx-auto max-w-7xl px-4 py-14 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-dusk-600 dark:text-dusk-400">Jejak langkah</p>
                <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 sm:text-3xl dark:text-white">Cara Reservasi</h2>
            </div>
        </div>

        <ol class="mt-7 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ([
                ['icon' => 'carrier', 'title' => 'Pilih Alat / Paket', 'desc' => 'Cek ketersediaan stok untuk tanggal tujuanmu di katalog.'],
                ['icon' => 'kalender', 'title' => 'Ajukan Reservasi', 'desc' => 'Isi tanggal dan kontak, biaya muncul otomatis sebelum checkout.'],
                ['icon' => 'dompet', 'title' => 'Bayar (Sandbox)', 'desc' => 'Lakukan simulasi pembayaran untuk mengonfirmasi reservasi.'],
                ['icon' => 'tenda', 'title' => 'Ambil & Kembalikan', 'desc' => 'Tunjukkan kartu pengambilan di gudang, pulangkan alat sesuai kondisi.'],
            ] as $index => ['icon' => $icon, 'title' => $title, 'desc' => $desc])
                <li class="glass sheen lift relative p-5">
                    <span class="absolute right-4 top-3 font-display text-4xl font-extrabold text-mountain-900/10 dark:text-white/10">
                        {{ str_pad($index + 1, 2, '0', STR_PAD_LEFT) }}
                    </span>
                    <span class="inline-flex h-11 w-11 items-center justify-center rounded-2xl bg-gradient-to-br from-pine-700 to-pine-500 text-white shadow-lg">
                        <x-outdoor-icon :name="$icon" class="h-[1.35rem] w-[1.35rem]" />
                    </span>
                    <p class="mt-3 font-display font-bold text-mountain-900 dark:text-white">{{ $title }}</p>
                    <p class="mt-1 text-sm leading-relaxed text-mountain-600 dark:text-mist-300">{{ $desc }}</p>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- ====================== KATEGORI ====================== --}}
    <section class="tk-section mx-auto max-w-7xl px-4 py-6 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-dusk-600 dark:text-dusk-400">Peta kategori</p>
        <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 sm:text-3xl dark:text-white">Mau bawa apa ke jalur?</h2>

        <div class="mt-6 flex flex-wrap gap-2.5">
            @foreach ($categories as $category)
                <a href="{{ route('public.catalog', ['category_id' => $category->id]) }}"
                   class="chip group">
                    <x-outdoor-icon name="panah" class="h-3.5 w-3.5 opacity-50 transition group-hover:translate-x-0.5 group-hover:opacity-100" />
                    {{ $category->name }}
                    <span class="rounded-full bg-white/60 px-2 text-[11px] font-extrabold text-pine-800 dark:bg-white/10 dark:text-pine-300">
                        {{ $category->equipment_count }}
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ====================== PERALATAN POPULER ====================== --}}
    <section class="tk-section tk-cream mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-dusk-600 dark:text-dusk-400">Favorit pendaki</p>
                <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 sm:text-3xl dark:text-white">Peralatan Populer</h2>
            </div>
            <a href="{{ route('public.catalog') }}" class="link-forest text-sm whitespace-nowrap">Lihat semua →</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($featuredEquipment as $item)
                <article class="glass sheen lift flex flex-col overflow-hidden">
                    <x-thumb :category="$item->category->name" :image="$item->image_path" class="h-36 tk-thumb" />
                    <div class="flex flex-1 flex-col p-5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="text-[11px] font-bold uppercase tracking-wider text-glacier-700 dark:text-glacier-300">{{ $item->category->name }}</span>
                            <x-badge-stock :available="$item->total_stock" :total="$item->total_stock" />
                        </div>
                        <h3 class="mt-1.5 font-display font-bold leading-snug text-mountain-900 dark:text-white">{{ $item->name }}</h3>
                        <p class="mt-1.5 line-clamp-2 text-sm text-mountain-600 dark:text-mist-300">{{ Str::limit($item->description, 90) }}</p>
                        <div class="mt-4 flex items-center justify-between border-t border-white/50 pt-3 dark:border-white/10">
                            <p class="font-display font-extrabold text-pine-700 dark:text-glacier-300">
                                Rp{{ number_format($item->daily_rate) }}
                                <span class="text-xs font-medium text-mountain-500 dark:text-mist-400">/hari</span>
                            </p>
                            <x-btn href="{{ auth()->check() ? route('user.reservation.form', ['alat' => $item->id]) : route('login') }}" variant="secondary" size="sm">
                                {{ auth()->check() ? 'Sewa' : 'Masuk untuk menyewa' }}
                            </x-btn>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ====================== PAKET ====================== --}}
    <section class="tk-section mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-dusk-600 dark:text-dusk-400">Satu langkah berangkat</p>
        <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 sm:text-3xl dark:text-white">Paket Sewa</h2>

        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($packages as $index => $package)
                <article class="glass sheen lift relative flex flex-col p-6 tk-package-card">
                    <span class="absolute -top-3 left-6 inline-flex -rotate-2 items-center gap-1.5 rounded-full bg-gradient-to-r from-dusk-500 to-dusk-400 px-3 py-1 text-[11px] font-extrabold uppercase tracking-wider text-mountain-900 shadow-lg shadow-dusk-600/40">
                        <x-outdoor-icon name="mahkota" class="h-3.5 w-3.5" /> Paket Hemat
                    </span>

                    <div class="flex items-start justify-between gap-3 pt-2">
                        <div>
                            <h3 class="font-display text-lg font-bold text-mountain-900 dark:text-white">{{ $package->name }}</h3>
                            <p class="mt-1 text-sm text-mountain-600 dark:text-mist-300">{{ Str::limit($package->description, 95) }}</p>
                        </div>
                        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br {{ $index % 2 === 0 ? 'from-pine-600 to-glacier-500 text-white' : 'from-glacier-400 to-pine-700 text-white' }} shadow-lg">
                            <x-outdoor-icon name="carrier" class="h-5 w-5" />
                        </span>
                    </div>

                    <ul class="mt-4 grid gap-2 text-sm text-mountain-700 dark:text-mist-200">
                        @foreach ($package->items as $item)
                            <li class="flex items-start gap-2">
                                <span class="mt-0.5 inline-flex h-[1.05rem] w-[1.05rem] shrink-0 items-center justify-center rounded-full bg-pine-600 text-[9px] font-extrabold text-white">
                                    {{ $item->qty }}
                                </span>
                                {{ $item->equipment->name }}
                            </li>
                        @endforeach
                    </ul>

                    <div class="grow"></div>

                    <div class="mt-5 flex items-end justify-between border-t border-white/50 pt-4 tk-price-row dark:border-white/10">
                        <p class="font-display text-xl font-extrabold text-pine-700 dark:text-glacier-300">
                            Rp{{ number_format($package->daily_rate) }}
                            <span class="text-xs font-medium text-mountain-500 dark:text-mist-400">/hari</span>
                        </p>
                        <x-btn href="{{ route('user.reservation.form', ['paket' => $package->id]) }}" variant="primary" size="sm">Ambil Paket</x-btn>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    {{-- ====================== ARTIKEL ====================== --}}
    <section class="tk-section tk-cream mx-auto max-w-7xl px-4 py-10 sm:px-6 lg:px-8">
        <div class="flex items-end justify-between gap-4">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-dusk-600 dark:text-dusk-400">Catatan jalur</p>
                <h2 class="mt-1.5 font-display text-2xl font-bold text-mountain-900 sm:text-3xl dark:text-white">Artikel Terbaru</h2>
            </div>
            <a href="{{ route('public.articles') }}" class="link-forest text-sm whitespace-nowrap">Semua artikel →</a>
        </div>

        <div class="mt-6 grid gap-5 sm:grid-cols-3">
            @foreach ($latestArticles as $article)
                <a href="{{ route('public.article.show', $article->slug) }}" class="glass sheen lift group block p-5">
                    <div class="flex items-center gap-2 text-xs text-mountain-500 dark:text-mist-400">
                        <x-outdoor-icon name="kalender" class="h-3.5 w-3.5 text-glacier-600 dark:text-glacier-400" />
                        {{ $article->created_at->translatedFormat('d F Y') }}
                    </div>
                    <h3 class="mt-2 font-display font-bold leading-snug text-mountain-900 group-hover:text-pine-700 dark:text-white dark:group-hover:text-glacier-300">{{ $article->title }}</h3>
                    <p class="mt-2 line-clamp-3 text-sm text-mountain-600 dark:text-mist-300">{{ $article->excerpt }}</p>
                    <span class="mt-3 inline-flex items-center gap-1.5 text-sm font-semibold text-pine-700 dark:text-glacier-300">
                        Baca selengkapnya
                        <x-outdoor-icon name="panah" class="h-4 w-4 transition-transform group-hover:translate-x-1" />
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- ====================== KONTAK ====================== --}}
    <section class="tk-section mx-auto max-w-7xl px-4 pb-4 pt-10 sm:px-6 lg:px-8">
        <div class="glass-dark sheen relative overflow-hidden rounded-2xl p-7 sm:p-9">
            <div class="grid gap-7 sm:grid-cols-2">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full bg-white/10 px-3 py-1 text-[11px] font-bold uppercase tracking-wider text-dusk-300">
                        <x-outdoor-icon name="tenda" class="h-3.5 w-3.5" /> Hubungi Basecamp
                    </span>
                    <h2 class="mt-3 font-display text-2xl font-bold text-white">Siap berangkat minggu ini?</h2>
                    <p class="mt-3 text-sm leading-relaxed text-mist-300">
                        Jam operasional: <strong class="text-dusk-300">{{ $contact['hours'] }}</strong>.
                        Datang atau kabari dulu supaya alat kami siapkan sebelum kamu jalan.
                    </p>
                    <div class="mt-5 flex flex-wrap gap-3">
                        <x-btn href="{{ route('public.catalog') }}" variant="primary" size="sm">Jelajahi Katalog</x-btn>
                        <x-btn href="{{ route('register') }}" variant="secondary" size="sm">Daftar Akun</x-btn>
                    </div>
                </div>

                <div class="space-y-3 text-sm text-mist-200">
                    <p class="flex items-start gap-2.5">
                        <x-outdoor-icon name="peta" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-400" />
                        {{ $contact['address'] }}
                    </p>
                    <p class="flex items-start gap-2.5">
                        <x-outdoor-icon name="lampu" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-400" />
                        Telepon/WA: {{ $contact['phone'] }}
                    </p>
                    <p class="flex items-start gap-2.5">
                        <x-outdoor-icon name="kompas" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-400" />
                        {{ $contact['email'] }}
                    </p>
                </div>
            </div>
        </div>
    </section>
</x-app-layout>
