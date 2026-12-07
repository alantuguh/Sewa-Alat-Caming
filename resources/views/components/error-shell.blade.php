@props([
    'code' => '404',
    'title' => 'Kamu tersesat di jalur pendakian',
    'message' => 'Halaman yang kamu cari sepertinya tertimbun salju atau belum pernah dibuka.',
    'primaryLabel' => 'Kembali ke Basecamp',
    'primaryHref' => '/',
])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $code }} · {{ config('app.name', 'TendaKu') }}</title>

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
                <x-theme-toggle />
            </div>
        </header>

        <main class="relative z-10 flex flex-1 items-center justify-center px-4 py-10">
            <x-mountain-bg variant="hero" class="opacity-90" />

            <div class="relative z-10 w-full max-w-xl text-center">
                <div class="glass sheen overflow-hidden p-7 shadow-glass-lg sm:p-10">
                    {{-- Ilustrasi: tenda + jalur hilang --}}
                    <svg class="mx-auto h-44 w-full max-w-xs" viewBox="0 0 260 180" fill="none" aria-hidden="true">
                        <path d="M10 150 70 96l44 38 50-56 46 44 40-30v58H10z" fill="#CFE3E6" class="dark:fill-[#12303D]" />
                        <path d="M10 162 80 124l56 30 58-34 56 30v30H10z" fill="#43A47C" fill-opacity=".45" class="dark:fill-[#1A4356]" />
                        <path d="M10 172 90 150l60 18 60-22 40 16v18H10z" fill="#0F3D2E" fill-opacity=".85" class="dark:fill-[#06141C]" />
                        <path d="M118 148l24-42 24 42h-48z" fill="#F59E0B" class="dark:fill-[#FB923C]" />
                        <path d="M142 106v42" stroke="#0B1F2A" stroke-width="3" stroke-linecap="round" />
                        <path d="M142 112l14-6-14-6" fill="#FB923C" />
                        <path d="M40 168c14-10 26 2 40-6s26 4 42-4" stroke="#0B1F2A" stroke-opacity=".35" stroke-width="2.5" stroke-linecap="round" stroke-dasharray="1 9" class="dark:stroke-white/30" />
                        <circle cx="34" cy="170" r="4" fill="#0B1F2A" fill-opacity=".5" class="dark:fill-white/50" />
                        <g stroke="#0B1F2A" stroke-opacity=".55" stroke-width="2.5" stroke-linecap="round" class="dark:stroke-white/60">
                            <path d="M210 40l8 8m0-8-8 8" />
                            <path d="M46 44l7 7m0-7-7 7" />
                        </g>
                    </svg>

                    <p class="mt-5 font-display text-6xl font-extrabold bg-gradient-to-br from-pine-700 via-glacier-500 to-dusk-500 bg-clip-text text-transparent">
                        {{ $code }}
                    </p>
                    <h1 class="mt-2 font-display text-xl font-bold text-mountain-900 sm:text-2xl dark:text-white">{{ $title }}</h1>
                    <p class="mx-auto mt-2 max-w-md text-sm leading-relaxed text-mountain-600 dark:text-mist-300">{{ $message }}</p>

                    <div class="mt-6 flex flex-col justify-center gap-3 sm:flex-row">
                        <x-btn :href="$primaryHref" variant="primary">
                            <x-outdoor-icon name="tenda" class="h-4 w-4" /> {{ $primaryLabel }}
                        </x-btn>
                        <x-btn href="/katalog" variant="secondary">
                            <x-outdoor-icon name="carrier" class="h-4 w-4" /> Lihat Katalog
                        </x-btn>
                    </div>
                </div>

                <p class="mt-6 text-xs text-mountain-500 dark:text-mist-400">
                    Petunjuk: cek lagi alamatnya, atau kembali ke jalur utama dari beranda.
                </p>
            </div>
        </main>
    </div>
</body>
</html>
