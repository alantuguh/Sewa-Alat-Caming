@props([
    'title' => '',
    'value' => '—',
    'icon' => 'gunung',
    'tone' => 'glacier',
    'hint' => null,
])

@php
    $wash = match ($tone) {
        'pine' => 'wash-pine',
        'dusk' => 'wash-dusk',
        'summit' => 'wash-summit',
        default => 'wash-glacier',
    };

    $iconTone = match ($tone) {
        'pine' => 'from-pine-600 to-pine-400 text-white',
        'dusk' => 'from-dusk-500 to-dusk-400 text-mountain-900',
        'summit' => 'from-pine-600 to-glacier-500 text-white',
        default => 'from-glacier-500 to-glacier-400 text-mountain-900',
    };
@endphp

<div {{ $attributes->merge(['class' => 'glass sheen lift p-5 ' . $wash]) }}>
    <div class="flex items-start justify-between gap-3">
        <div class="min-w-0">
            <p class="text-[11px] font-bold uppercase tracking-wider text-mountain-600/80 dark:text-mist-300">{{ $title }}</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-mountain-900 dark:text-white">{{ $value }}</p>
            @if ($hint)
                <p class="mt-1 text-xs text-mountain-600/90 dark:text-mist-300">{{ $hint }}</p>
            @endif
        </div>
        <span class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br shadow-lg {{ $iconTone }}">
            <x-outdoor-icon :name="$icon" class="w-6 h-6" />
        </span>
    </div>
</div>
