@props([
    'title' => '',
    'note' => null,
    'type' => 'bar',
    'labels' => [],
    'data' => [],
    'label' => null,
    'config' => [],
    'height' => 'h-72',
])

@php
    $payload = array_filter([
        'labels' => array_values($labels),
        'data' => array_values($data),
        'label' => $label,
    ], fn ($v) => $v !== null) + $config;
@endphp

<x-glass-card pad="p-5">
    <div class="flex flex-wrap items-start justify-between gap-2">
        <div>
            <h3 class="font-display text-base font-bold text-mountain-900 dark:text-white">{{ $title }}</h3>
            @if ($note)
                <p class="mt-0.5 text-xs text-mountain-600 dark:text-mist-400">{{ $note }}</p>
            @endif
        </div>
        @if ($badge ?? null)
            {{ $badge }}
        @endif
    </div>

    <div class="relative mt-4 {{ $height }}" data-chart-root>
        <canvas data-chart="{{ $type }}" role="img" aria-label="{{ $title }}"></canvas>
        <script type="application/json" data-chart-config>{!! json_encode($payload, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>
    </div>
</x-glass-card>
