@props(['status'])

@if ($status)
    <div {{ $attributes->merge(['class' => 'glass inline-flex items-center gap-2 rounded-full px-4 py-2 text-sm font-semibold text-pine-800 ring-1 ring-inset ring-pine-500/30 dark:text-pine-300 dark:ring-pine-400/40']) }}>
        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" d="M20 6 9 17l-5-5" />
        </svg>
        {{ $status }}
    </div>
@endif
