<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ?? 'Masuk' }} · {{ config('app.name', 'TendaKu') }}</title>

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
<body class="sky-page font-sans text-mountain-900 dark:text-mist-100 antialiased">
    <div class="relative flex min-h-screen flex-col overflow-hidden">
        <header class="relative z-20">
            <div class="mx-auto flex h-16 max-w-6xl items-center justify-between px-4 sm:px-6">
                <x-brand />
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="hidden items-center gap-1.5 rounded-full border border-white/50 bg-white/55 px-3 py-1.5 text-xs font-semibold text-mountain-700 backdrop-blur-md transition hover:bg-white/85 sm:inline-flex dark:border-white/15 dark:bg-white/10 dark:text-mist-100">
                        <x-outdoor-icon name="gunung" class="h-3.5 w-3.5" /> {{ __('Kembali ke basecamp') }}
                    </a>
                    <x-theme-toggle />
                </div>
            </div>
        </header>

        <main class="relative z-10 flex flex-1 items-center justify-center px-4 py-8 sm:py-12">
            <div class="pointer-events-none absolute inset-0 z-0 overflow-hidden" aria-hidden="true">
                <div class="auth-mountain" style="background-image: url('{{ asset('images/mountain-sunrise.jpg') }}')"></div>
            </div>

            <div class="relative z-10 grid w-full max-w-6xl items-center gap-10 lg:grid-cols-2 lg:gap-14">
                <div class="mx-auto w-full max-w-md lg:mx-0">
                    <div class="glass sheen p-6 sm:p-8 shadow-glass-lg">
                        <div class="mb-6 text-center">
                            <span class="mx-auto inline-flex h-12 w-12 items-center justify-center rounded-2xl bg-gradient-to-br from-pine-700 via-pine-600 to-glacier-500 text-white shadow-lg ring-1 ring-white/30">
                                <x-outdoor-icon name="kompas" class="h-6 w-6" />
                            </span>
                            <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.18em] text-mountain-500 dark:text-mist-400">
                                {{ $subtitle ?? 'Basecamp TendaKu' }}
                            </p>
                        </div>

                        {{ $slot }}
                    </div>

                    <p class="mt-6 text-center text-xs text-mountain-500 dark:text-mist-400">
                        &copy; {{ now()->year }} {{ config('app.name', 'TendaKu') }} — sewa alat camping &amp; pendakian
                    </p>
                </div>

                <div class="hidden lg:flex lg:flex-col lg:items-start lg:gap-6 lg:pl-4">
                    <span class="inline-flex items-center gap-2 rounded-xl border border-white/40 bg-white/20 px-4 py-2 text-[11px] font-bold uppercase tracking-[0.16em] text-white backdrop-blur-md shadow-glass [text-shadow:0_1px_8px_rgba(11,31,42,.35)] dark:border-white/20 dark:bg-white/10">
                        <x-outdoor-icon name="tenda" class="h-4 w-4" /> {{ __('Sewa Alat Camping') }}
                    </span>

                    <h2 class="font-display text-4xl font-extrabold leading-[1.08] tracking-tight text-white drop-shadow-[0_2px_16px_rgba(11,31,42,.5)] xl:text-5xl">
                        {{ __('Perlengkapan Siap,') }}
                        <span class="text-dusk-400">{{ __('Pendakian Tenang.') }}</span>
                    </h2>

                    <p class="max-w-md text-sm leading-relaxed text-white/90 drop-shadow-[0_1px_10px_rgba(11,31,42,.55)] sm:text-base">
                        {{ __('Pesan tenda, sleeping bag, dan perlengkapan outdoor lainnya secara online. Praktis, terawat, dan siap menemani petualanganmu di basecamp.') }}
                    </p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
