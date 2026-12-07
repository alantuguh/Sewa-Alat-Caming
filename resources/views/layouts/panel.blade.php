<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    @php
        $metaTitle = config('app.name', 'TendaKu').(isset($title) ? ' · '.$title : '').' · Panel '.auth()->user()->role->label();
    @endphp
    <title>{{ $metaTitle }}</title>
    <meta name="robots" content="noindex, nofollow">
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
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Outfit:wght@500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="sky-page font-sans text-mountain-900 dark:text-mist-100 antialiased"
      x-data="{ sidebarOpen: false }">
    @php
        $accent = \App\Support\Theme::accent();
        $user = auth()->user();
    @endphp

    <div class="min-h-screen lg:flex lg:items-start lg:gap-4 lg:p-4">

        {{-- Overlay mobile --}}
        <div class="fixed inset-0 z-40 bg-mountain-950/50 backdrop-blur-sm lg:hidden" x-show="sidebarOpen" x-cloak style="display: none;" @click="sidebarOpen = false" aria-hidden="true"></div>

        {{-- ====================== SIDEBAR KACA (PINE GELAP) ====================== --}}
        <aside class="glass-dark fixed inset-y-0 left-0 z-50 flex w-72 flex-col text-mist-100 transition-transform duration-300 lg:sticky lg:top-4 lg:z-10 lg:h-[calc(100vh-2rem)] lg:w-72 lg:shrink-0 lg:rounded-2xl"
               :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               aria-label="Menu panel">

            <div class="flex h-16 shrink-0 items-center justify-between gap-2 border-b border-white/10 px-5">
                <a href="{{ route('home') }}" class="flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-glacier-400 rounded-lg">
                    <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br {{ $accent['chip'] }} text-white shadow-lg ring-1 ring-white/25">
                        <x-outdoor-icon name="tenda" class="h-5 w-5" :stroke-width="1.9" />
                    </span>
                    <span class="font-display text-lg font-extrabold tracking-tight text-white">
                        Tenda<span class="bg-gradient-to-r from-dusk-500 to-dusk-400 bg-clip-text text-transparent">Ku</span>
                    </span>
                </a>
                <button type="button" class="lg:hidden rounded-full p-1.5 text-mist-300 hover:bg-white/10" @click="sidebarOpen = false" aria-label="Tutup menu">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>

            <div class="px-5 pt-4">
                <x-role-badge :role="$user->role" />
            </div>

            <nav class="scroll-slim flex-1 overflow-y-auto px-3 py-4 space-y-6">
                @include('partials.sidebar')
            </nav>

            <div class="shrink-0 border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gradient-to-br {{ $accent['chip'] }} text-xs font-extrabold text-white shadow-md">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ $user->name }}</p>
                        <p class="truncate text-xs text-mist-400">{{ $user->role->label() }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="rounded-full p-2 text-mist-300 transition hover:bg-white/10 hover:text-white focus-visible:outline-2 focus-visible:outline-glacier-400" title="Keluar" aria-label="Keluar">
                            <x-outdoor-icon name="keluar" class="h-4 w-4" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- ====================== KONTEN ====================== --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="glass-strong sticky top-0 z-30 flex h-16 items-center gap-3 border-b border-white/40 px-4 sm:px-6 dark:border-white/10 lg:mx-4 lg:mt-4 lg:rounded-2xl">
                <button type="button" class="inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/50 bg-white/55 text-mountain-700 backdrop-blur-md transition hover:bg-white/85 lg:hidden dark:border-white/15 dark:bg-white/10 dark:text-mist-100"
                        @click="sidebarOpen = true" aria-label="Buka menu">
                    <x-outdoor-icon name="menu" class="h-5 w-5" />
                </button>

                <div class="min-w-0 flex-1">
                    <h1 class="truncate font-display text-lg font-bold text-mountain-900 sm:text-xl dark:text-white">
                        {{ $heading ?? 'Dashboard' }}
                    </h1>
                </div>

                <span class="hidden text-xs font-semibold uppercase tracking-wider text-mountain-500 sm:inline dark:text-mist-400">
                    {{ $accent['label'] }}
                </span>

                <a href="{{ route('home') }}" class="hidden items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1.5 text-xs font-semibold text-mountain-700 backdrop-blur-md transition hover:bg-white/85 sm:inline-flex dark:border-white/15 dark:bg-white/10 dark:text-mist-100">
                    <x-outdoor-icon name="gunung" class="h-3.5 w-3.5" /> {{ __('Aplikasi Publik') }}
                </a>

                @php($unreadCount = auth()->user()->unreadNotifications()->count())
                <a href="{{ route('notifications.index') }}"
                   class="relative inline-flex h-10 w-10 items-center justify-center rounded-full border border-white/50 bg-white/55 text-mountain-700 backdrop-blur-md transition hover:bg-white/85 dark:border-white/15 dark:bg-white/10 dark:text-mist-100"
                   aria-label="Notifikasi{{ $unreadCount ? ' ('.$unreadCount.' baru)' : '' }}">
                    <x-outdoor-icon name="lonceng" class="h-4.5 w-4.5" />
                    @if ($unreadCount > 0)
                        <span class="absolute -right-0.5 -top-0.5 inline-flex h-4 min-w-4 items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-bold text-white">
                            {{ $unreadCount > 9 ? '9+' : $unreadCount }}
                        </span>
                    @endif
                </a>

                <x-theme-toggle />
            </header>

            <x-flash />

            <main class="flex-1 p-4 sm:p-6">
                {{ $slot }}
            </main>

            <footer class="px-4 py-5 text-xs text-mountain-500 sm:px-6 dark:text-mist-400">
                <div class="flex flex-col justify-between gap-2 sm:flex-row">
                    <span>&copy; {{ now()->year }} {{ config('app.name', 'TendaKu') }} · Panel {{ $user->role->label() }}</span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-outdoor-icon name="gunung" class="h-3.5 w-3.5 text-dusk-500" />
                        Basecamp {{ \App\Models\Setting::get('operational_hours', '08.00 - 20.00 WIB') }}
                    </span>
                </div>
            </footer>
        </div>
    </div>
</body>
</html>
