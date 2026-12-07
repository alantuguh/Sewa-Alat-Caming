<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = config('app.name', 'TendaKu').(isset($title) ? ' · '.$title : '');
        $metaDesc = $metaDescription ?? (\App\Models\Setting::get('site_description', 'Sewa tenda & alat camping lengkap. Pesan online, bayar fleksibel, ambil di basecamp.'));
        $canonical = url()->current();
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="description" content="{{ $metaDesc }}">
    <link rel="canonical" href="{{ $canonical }}">
    <meta name="robots" content="index, follow">
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $metaTitle }}">
    <meta property="og:description" content="{{ $metaDesc }}">
    <meta property="og:url" content="{{ $canonical }}">
    <meta property="og:site_name" content="{{ config('app.name') }}">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="theme-color" content="#14532d">
    <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="any">

    <script>
        (function () {
            var t = null;
            try { t = localStorage.getItem('tendaku-theme'); } catch (e) {}
            var prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (t === 'dark' || (t === null && prefersDark)) {
                document.documentElement.classList.add('dark');
            }
        })();
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Poppins:wght@500;600;700;800&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/theme.css', 'resources/js/app.js'])
</head>
<body class="tk sky-page font-sans text-mountain-900 dark:text-mist-100 min-h-screen flex flex-col antialiased">
    <a href="#konten-utama" class="sr-only focus:not-sr-only focus:fixed focus:top-3 focus:left-3 focus:z-50 focus:rounded-xl focus:bg-pine-700 focus:px-4 focus:py-2 focus:text-white focus:shadow-lg">
        Lewati ke konten
    </a>

    {{-- ====================== NAVBAR KACA ====================== --}}
    <header class="sticky top-0 z-40 tk-navbar{{ request()->routeIs('home') ? ' tk-navbar--hero' : '' }}" x-data="{ mobileOpen: false }" @toggle-mobile-menu.window="mobileOpen = !mobileOpen">
        <div class="glass-strong border-b border-white/40 dark:border-white/10">
            <div class="mx-auto flex h-16 max-w-7xl items-center justify-between gap-3 px-4 sm:px-6 lg:px-8">
                <x-brand />

                <nav class="hidden items-center gap-1 md:flex" aria-label="Navigasi utama">
                    @guest
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">{{ __('Beranda') }}</x-nav-link>
                        <x-nav-link :href="route('public.catalog')" :active="request()->routeIs('public.catalog')">{{ __('Katalog') }}</x-nav-link>
                        <x-nav-link :href="route('public.articles')" :active="request()->routeIs('public.articles')">{{ __('Artikel') }}</x-nav-link>
                        <x-nav-link :href="route('public.track')" :active="request()->routeIs('public.track*')">{{ __('Cek Reservasi') }}</x-nav-link>
                    @else
                        <x-nav-link :href="auth()->user()->hasAtLeast(\App\Enums\Role::Staff) ? route('staff.dashboard') : route('user.dashboard')"
                                    :active="request()->routeIs(['user.dashboard', 'staff.dashboard', 'admin.dashboard', 'admin.dashboard'])">{{ __('Dashboard') }}</x-nav-link>
                        <x-nav-link :href="route('public.catalog')" :active="request()->routeIs('public.catalog')">{{ __('Katalog') }}</x-nav-link>
                        <x-nav-link :href="route('user.reservation.form')" :active="request()->routeIs('user.reservation.form')">{{ __('Reservasi') }}</x-nav-link>
                        <x-nav-link :href="route('user.reservation.history')" :active="request()->routeIs('user.reservation.history') || request()->routeIs('user.reservation.show')">{{ __('Riwayat Sewa') }}</x-nav-link>
                    @endguest
                </nav>

                <div class="flex items-center gap-2">
                    <x-theme-toggle />

                    @guest
                        <div class="hidden items-center gap-2 md:flex">
                            <x-btn href="{{ route('login') }}" variant="secondary" size="sm">{{ __('Masuk') }}</x-btn>
                            <x-btn href="{{ route('register') }}" variant="primary" size="sm">{{ __('Daftar') }}</x-btn>
                        </div>
                    @else
                        <div class="relative hidden md:block" x-data="{ open: false }" @keydown.escape.stop="open = false">
                            <button type="button" class="inline-flex items-center gap-2 rounded-full border border-white/50 bg-white/55 px-3 py-2 text-sm font-semibold text-mountain-800 backdrop-blur-md transition hover:bg-white/85 dark:border-white/15 dark:bg-white/10 dark:text-mist-100 dark:hover:bg-white/20 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glacier-500"
                                    @click="open = !open" :aria-expanded="open" aria-haspopup="true">
                                <span class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gradient-to-br from-glacier-400 to-pine-600 text-[10px] font-bold text-white">
                                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                                </span>
                                <span class="max-w-[8rem] truncate">{{ auth()->user()->name }}</span>
                                <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="m6 9 6 6 6-6"/></svg>
                            </button>
                            <div class="absolute right-0 z-30 mt-2 w-56 origin-top-right"
                                 x-show="open" x-transition.origin.top.right x-cloak style="display: none;">
                                <div class="glass-strong overflow-hidden rounded-2xl p-1.5 shadow-glass-lg">
                                    <div class="px-3 py-2 text-xs text-mountain-500 dark:text-mist-400">{{ auth()->user()->email }}</div>
                                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-semibold text-mountain-800 hover:bg-white/70 dark:text-mist-100 dark:hover:bg-white/10">
                                        <x-outdoor-icon name="pengguna" class="h-4 w-4" /> {{ __('Profil') }}
                                    </a>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="flex w-full items-center gap-2 rounded-xl px-3 py-2 text-left text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">
                                            <x-outdoor-icon name="keluar" class="h-4 w-4" /> {{ __('Keluar') }}
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endguest

                    <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/50 bg-white/55 text-mountain-700 backdrop-blur-md transition hover:bg-white/85 md:hidden dark:border-white/15 dark:bg-white/10 dark:text-mist-100"
                            @click="$dispatch('toggle-mobile-menu')" :aria-expanded="mobileOpen" aria-label="Buka menu">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true"><path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16"/></svg>
                    </button>
                </div>
            </div>

            {{-- Menu mobile --}}
            <div class="tk-mobile-menu border-t border-white/40 dark:border-white/10 md:hidden" x-show="mobileOpen" x-cloak style="display: none;" x-transition>
                <div class="mx-auto max-w-7xl space-y-1 px-4 py-3">
                    @guest
                        <x-responsive-nav-link :href="route('home')">{{ __('Beranda') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('public.catalog')">{{ __('Katalog') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('public.articles')">{{ __('Artikel') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('public.track')">{{ __('Cek Reservasi') }}</x-responsive-nav-link>
                        <div class="grid grid-cols-2 gap-2 pt-2">
                            <x-btn href="{{ route('login') }}" variant="secondary" size="sm" class="w-full">{{ __('Masuk') }}</x-btn>
                            <x-btn href="{{ route('register') }}" variant="primary" size="sm" class="w-full">{{ __('Daftar') }}</x-btn>
                        </div>
                    @else
                        <x-responsive-nav-link :href="auth()->user()->hasAtLeast(\App\Enums\Role::Staff) ? route('staff.dashboard') : route('user.dashboard')">{{ __('Dashboard') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('public.catalog')">{{ __('Katalog') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('user.reservation.form')">{{ __('Reservasi') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('user.reservation.history')">{{ __('Riwayat Sewa') }}</x-responsive-nav-link>
                        <x-responsive-nav-link :href="route('profile.edit')">{{ __('Profil') }}</x-responsive-nav-link>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="mt-1 flex w-full items-center gap-2 rounded-xl px-4 py-2.5 text-start text-sm font-semibold text-rose-600 hover:bg-rose-50 dark:text-rose-400 dark:hover:bg-rose-500/10">
                                <x-outdoor-icon name="keluar" class="h-4 w-4" /> {{ __('Keluar') }}
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </header>

    <div class="tk-flash-wrap"><x-flash /></div>

    @isset($header)
        <div class="tk-page-head relative border-b border-white/40 bg-white/30 backdrop-blur-xl dark:border-white/10 dark:bg-white/5">
            <div class="mx-auto max-w-7xl px-4 py-7 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </div>
    @endisset

    <main id="konten-utama" class="relative z-10 flex-1">
        {{ $slot }}
    </main>

    {{-- ====================== FOOTER ====================== --}}
    <footer class="relative mt-16 overflow-hidden bg-gradient-to-b from-mountain-900 to-pine-900 text-mist-200 dark:from-mountain-950 dark:to-black">
        <svg class="absolute -top-px left-0 h-10 w-full fill-mountain-900 dark:fill-mountain-950" viewBox="0 0 1440 60" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0 60V34l130-20 140 26 160-32 150 28 160-22 170 30 160-26 150 20 120-14v36z" />
        </svg>

        <div class="relative mx-auto max-w-7xl px-4 pb-8 pt-14 sm:px-6 lg:px-8">
            <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-4">
                <div class="lg:col-span-2">
                    <x-brand />
                    <p class="mt-3 max-w-sm text-sm leading-relaxed text-mist-300">
                        Sewa alat camping &amp; pendakian tanpa ribet — tenda, sleeping bag, lampu, kompor, sampai carrier.
                        Reservasi online, ambil di basecamp, kembali setelah petualanganmu.
                    </p>
                </div>

                <nav aria-label="Tautan footer">
                    <h3 class="font-display text-sm font-bold uppercase tracking-wider text-dusk-400">Jelajahi</h3>
                    <ul class="mt-3 space-y-2 text-sm">
                        <li><a href="{{ route('public.catalog') }}" class="hover:text-white transition">Katalog Alat</a></li>
                        <li><a href="{{ route('public.articles') }}" class="hover:text-white transition">Artikel &amp; Panduan</a></li>
                        <li><a href="{{ route('user.reservation.form') }}" class="hover:text-white transition">Buat Reservasi</a></li>
                        <li><a href="{{ route('login') }}" class="hover:text-white transition">Masuk / Daftar</a></li>
                    </ul>
                </nav>

                <div>
                    <h3 class="font-display text-sm font-bold uppercase tracking-wider text-dusk-400">Basecamp</h3>
                    <ul class="mt-3 space-y-2 text-sm text-mist-300">
                        <li class="flex items-start gap-2"><x-outdoor-icon name="jam" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-400" /> Jam operasional {{ \App\Models\Setting::get('operational_hours', '08.00 - 20.00 WIB') }}</li>
                        <li class="flex items-start gap-2"><x-outdoor-icon name="peta" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-400" /> {{ \App\Models\Setting::get('business_address', 'Jl. Raya Puncak No. 8, Bogor') }}</li>
                        <li class="flex items-start gap-2"><x-outdoor-icon name="kompas" class="mt-0.5 h-4 w-4 shrink-0 text-glacier-400" /> {{ \App\Models\Setting::get('business_email', 'halo@tendaku.test') }}</li>
                    </ul>
                </div>
            </div>

            <div class="mt-10 flex flex-col items-center justify-between gap-3 border-t border-white/10 pt-6 text-xs text-mist-400 sm:flex-row">
                <span>&copy; {{ now()->year }} {{ config('app.name', 'TendaKu') }} — Sewa Alat Camping</span>
                <span class="inline-flex items-center gap-1.5">
                    <x-outdoor-icon name="gunung" class="h-3.5 w-3.5 text-dusk-400" />
                    Sampai jumpa di jalur pendakian
                </span>
            </div>
        </div>
    </footer>

    {{-- Lapisan tampilan saja: status navbar saat scroll + fade-in halus --}}
    <script>
        (function () {
            var bar = document.querySelector('.tk-navbar');
            if (bar) {
                var syncNav = function () {
                    bar.classList.toggle('is-scrolled', window.scrollY > 24);
                };
                syncNav();
                window.addEventListener('scroll', syncNav, { passive: true });
            }

            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

            var items = Array.prototype.slice.call(document.querySelectorAll('main .glass, main .lift'));
            if (!items.length || !('IntersectionObserver' in window)) return;

            items.forEach(function (el) { el.classList.add('tk-reveal'); });

            var io = new IntersectionObserver(function (entries) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('tk-in');
                        io.unobserve(entry.target);
                    }
                });
            }, { threshold: 0, rootMargin: '0px 0px -48px 0px' });

            items.forEach(function (el) { io.observe(el); });

            setTimeout(function () {
                var limit = window.innerHeight;
                items.forEach(function (el) {
                    var r = el.getBoundingClientRect();
                    if (r.bottom > 0 && r.top < limit) {
                        el.classList.add('tk-in');
                        io.unobserve(el);
                    }
                });
            }, 2500);
        })();
    </script>
</body>
</html>
