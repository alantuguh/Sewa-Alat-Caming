@props([
    'category' => '',
    'image' => null,
    'label' => null,
    'class' => 'h-40',
])

@php
    $icon = match ($category) {
        'Tenda & Shelter' => 'tenda',
        'Tidur & Matras' => 'tidur',
        'Perabot Camping' => 'kursi',
        'Lampu & Kelistrikan' => 'lampu',
        'Ransel & Tas' => 'carrier',
        'Kompor & Masak' => 'kompor',
        default => 'gunung',
    };
@endphp

<div {{ $attributes->merge([
    'class' => 'relative flex items-center justify-center overflow-hidden bg-gradient-to-br from-glacier-100 via-mist-100 to-pine-100 dark:from-mountain-800 dark:via-mountain-900 dark:to-pine-950 ' . $class,
]) }} aria-hidden="true">
    @if ($image)
        <img src="{{ asset($image) }}" alt="" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
        <span class="absolute inset-0 bg-gradient-to-t from-mountain-900/25 via-transparent to-transparent"></span>
    @else
        <span class="absolute -right-6 -top-8 h-28 w-28 rounded-full bg-white/50 blur-2xl dark:bg-glacier-400/10"></span>
        <span class="absolute -left-8 bottom-0 h-24 w-24 rounded-full bg-dusk-300/30 blur-2xl dark:bg-dusk-500/10"></span>

        <svg class="absolute inset-x-0 bottom-0 h-1/3 w-full fill-pine-700/10 dark:fill-white/5" viewBox="0 0 400 100" preserveAspectRatio="none">
            <path d="M0 100 60 60l50 30 60-50 55 45 55-35 60 40 60-25v35z" />
            <path d="M0 100 80 72l60 22 70-30 60 26 70-18 60 22v6z" />
        </svg>

        <span class="relative z-10 inline-flex items-center justify-center">
            <x-outdoor-icon :name="$icon" class="h-14 w-14 text-pine-800/70 dark:text-glacier-300/80" :stroke-width="1.4" />
        </span>
    @endif

    @if ($label)
        <span class="absolute left-3 top-3 z-10 rounded-full bg-white/70 px-2.5 py-1 text-[10px] font-bold uppercase tracking-wider text-mountain-700 backdrop-blur-md dark:bg-white/10 dark:text-mist-200">
            {{ $label }}
        </span>
    @endif
</div>
