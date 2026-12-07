@props([
    'size' => 'md',
    'href' => null,
])

@php
    $href = $href ?? route('home');
    $iconBox = match ($size) {
        'lg' => 'h-12 w-12 rounded-2xl',
        'sm' => 'h-8 w-8 rounded-lg',
        default => 'h-9 w-9 rounded-xl',
    };
    $iconSize = match ($size) {
        'lg' => 'w-7 h-7',
        'sm' => 'w-4 h-4',
        default => 'w-5 h-5',
    };
    $textSize = match ($size) {
        'lg' => 'text-2xl',
        'sm' => 'text-base',
        default => 'text-lg',
    };
@endphp

<a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center gap-2.5 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-glacier-500 rounded-xl']) }}>
    <span class="inline-flex {{ $iconBox }} items-center justify-center bg-gradient-to-br from-pine-700 via-pine-600 to-glacier-500 text-white shadow-lg shadow-pine-900/30 ring-1 ring-white/30">
        <x-outdoor-icon name="tenda" :class="$iconSize" :stroke-width="1.9" />
    </span>
    <span class="font-display {{ $textSize }} font-extrabold tracking-tight text-mountain-900 dark:text-white">
        Tenda<span class="bg-gradient-to-r from-dusk-500 to-dusk-400 bg-clip-text text-transparent">Ku</span>
    </span>
</a>
