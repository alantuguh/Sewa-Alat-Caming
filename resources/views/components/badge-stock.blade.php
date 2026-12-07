@props([
    'available' => 0,
    'total' => null,
])

@php
    $total = $total ?? $available;

    if ($available <= 0) {
        $style = ['light' => 'bg-rose-100 text-rose-800 ring-rose-500/30', 'dark' => 'dark:bg-rose-500/15 dark:text-rose-300 dark:ring-rose-500/40', 'label' => 'Habis'];
    } elseif ($available <= 3 && $available < $total) {
        $style = ['light' => 'bg-dusk-100 text-dusk-800 ring-dusk-500/30', 'dark' => 'dark:bg-dusk-500/15 dark:text-dusk-300 dark:ring-dusk-500/40', 'label' => 'Menipis'];
    } else {
        $style = ['light' => 'bg-pine-100 text-pine-800 ring-pine-500/30', 'dark' => 'dark:bg-pine-500/20 dark:text-pine-300 dark:ring-pine-400/40', 'label' => 'Tersedia'];
    }
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold uppercase tracking-wider ring-1 ring-inset whitespace-nowrap ' . $style['light'] . ' ' . $style['dark'],
]) }}>
    <span class="h-1.5 w-1.5 rounded-full bg-current" aria-hidden="true"></span>
    {{ $style['label'] }} · {{ $available }}<span class="font-medium opacity-60">/{{ $total }}</span>
</span>
