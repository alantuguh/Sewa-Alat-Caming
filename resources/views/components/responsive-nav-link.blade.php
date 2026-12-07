@props(['active'])

@php
$classes = ($active ?? false)
            ? 'flex items-center gap-2.5 rounded-xl bg-gradient-to-r from-pine-700 to-pine-500 px-4 py-2.5 text-sm font-semibold text-white shadow-md shadow-pine-900/30 transition duration-200'
            : 'flex items-center gap-2.5 rounded-xl px-4 py-2.5 text-sm font-semibold text-mountain-700 hover:bg-white/70 dark:text-mist-200 dark:hover:bg-white/10 transition duration-200';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
