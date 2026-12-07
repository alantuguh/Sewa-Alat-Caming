@props([
    'title' => 'Belum ada jejak di jalur ini',
    'message' => 'Coba ubah filter atau mulai dari awal ya.',
    'icon' => 'kompas',
    'href' => null,
    'label' => 'Kembali ke Beranda',
])

<div {{ $attributes->merge(['class' => 'glass sheen px-6 py-12 text-center']) }}>
    <span class="mx-auto inline-flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-pine-600 to-glacier-500 text-white shadow-lg animate-float-slow">
        <x-outdoor-icon :name="$icon" class="w-8 h-8" />
    </span>
    <h3 class="mt-5 font-display text-xl font-bold text-mountain-900 dark:text-white">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm text-mountain-600 dark:text-mist-300">{{ $message }}</p>
    @if ($href)
        <div class="mt-6">
            <x-btn :href="$href" variant="primary">{{ $label }}</x-btn>
        </div>
    @endif
</div>
