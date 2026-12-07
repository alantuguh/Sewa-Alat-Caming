@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold text-white bg-gradient-to-br from-pine-700 to-pine-500 shadow-md shadow-pine-900/30 transition duration-200'
            : 'inline-flex items-center gap-1.5 rounded-full px-4 py-2 text-sm font-semibold text-mountain-700 hover:bg-white/70 hover:text-mountain-900 dark:text-mist-200 dark:hover:bg-white/10 dark:hover:text-white transition duration-200 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-glacier-500';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
