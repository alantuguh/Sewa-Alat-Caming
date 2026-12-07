@props([
    'status' => '',
    'label' => null,
])

@php
    $key = strtolower(trim((string) $status));

    $style = match ($key) {
        'pending' => [
            'light' => 'bg-dusk-100 text-dusk-800 ring-dusk-500/30',
            'dark' => 'dark:bg-dusk-500/15 dark:text-dusk-300 dark:ring-dusk-500/40',
            'icon' => 'lampu',
            'default' => 'Menunggu',
        ],
        'confirmed' => [
            'light' => 'bg-pine-100 text-pine-800 ring-pine-500/30',
            'dark' => 'dark:bg-pine-500/20 dark:text-pine-300 dark:ring-pine-400/40',
            'icon' => 'cek',
            'default' => 'Dikonfirmasi',
        ],
        'completed' => [
            'light' => 'bg-glacier-100 text-glacier-800 ring-glacier-500/30',
            'dark' => 'dark:bg-glacier-500/15 dark:text-glacier-300 dark:ring-glacier-400/40',
            'icon' => 'puncak',
            'default' => 'Selesai',
        ],
        'cancelled', 'canceled', 'failed' => [
            'light' => 'bg-mountain-100 text-mountain-700 ring-mountain-400/40',
            'dark' => 'dark:bg-white/10 dark:text-mountain-200 dark:ring-white/15',
            'icon' => 'keluar',
            'default' => 'Dibatalkan',
        ],
        'paid', 'success' => [
            'light' => 'bg-pine-100 text-pine-800 ring-pine-500/30',
            'dark' => 'dark:bg-pine-500/20 dark:text-pine-300 dark:ring-pine-400/40',
            'icon' => 'cek',
            'default' => 'Lunas',
        ],
        'unpaid' => [
            'light' => 'bg-dusk-100 text-dusk-800 ring-dusk-500/30',
            'dark' => 'dark:bg-dusk-500/15 dark:text-dusk-300 dark:ring-dusk-500/40',
            'icon' => 'dompet',
            'default' => 'Belum Dibayar',
        ],
        'refunded' => [
            'light' => 'bg-glacier-100 text-glacier-800 ring-glacier-500/30',
            'dark' => 'dark:bg-glacier-500/15 dark:text-glacier-300 dark:ring-glacier-400/40',
            'icon' => 'panah',
            'default' => 'Refund',
        ],
        default => [
            'light' => 'bg-mountain-100 text-mountain-700 ring-mountain-400/40',
            'dark' => 'dark:bg-white/10 dark:text-mountain-200 dark:ring-white/15',
            'icon' => 'kompas',
            'default' => ucfirst($key),
        ],
    };
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider ring-1 ring-inset ' . $style['light'] . ' ' . $style['dark'],
]) }}>
    <x-outdoor-icon :name="$style['icon']" class="w-3.5 h-3.5" :stroke-width="2.4" />
    {{ $label ?? $style['default'] }}
</span>
