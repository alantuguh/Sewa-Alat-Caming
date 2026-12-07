@php
    $flashes = [
        'success' => ['label' => 'Kabar dari Basecamp', 'icon' => 'cek', 'classes' => 'bg-pine-100/80 text-pine-800 ring-pine-500/30 dark:bg-pine-500/15 dark:text-pine-300 dark:ring-pine-400/40', 'iconClasses' => 'bg-pine-600 text-white'],
        'error' => ['label' => 'Hambatan di Jalur', 'icon' => 'perisai', 'classes' => 'bg-rose-100/80 text-rose-800 ring-rose-500/30 dark:bg-rose-500/15 dark:text-rose-300 dark:ring-rose-400/40', 'iconClasses' => 'bg-rose-600 text-white'],
        'warning' => ['label' => 'Awas, Medan Curam', 'icon' => 'lampu', 'classes' => 'bg-dusk-100/80 text-dusk-800 ring-dusk-500/30 dark:bg-dusk-500/15 dark:text-dusk-300 dark:ring-dusk-500/40', 'iconClasses' => 'bg-dusk-500 text-mountain-900'],
        'info' => ['label' => 'Kabar Basecamp', 'icon' => 'kompas', 'classes' => 'bg-glacier-100/80 text-glacier-800 ring-glacier-500/30 dark:bg-glacier-500/15 dark:text-glacier-300 dark:ring-glacier-400/40', 'iconClasses' => 'bg-glacier-500 text-mountain-900'],
    ];
@endphp

@php
    $messages = collect(['success' => session('success'), 'error' => session('error'), 'warning' => session('warning'), 'info' => session('info')])
        ->filter()
        ->map(fn ($message, $type) => ['type' => $type, 'message' => $message])
        ->values();
@endphp

@if ($messages->isNotEmpty())
    <div class="mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 pt-4 space-y-3" x-data role="status" aria-live="polite">
        @foreach ($messages as $flash)
            @php $style = $flashes[$flash['type']]; @endphp
            <div x-data="{ show: true }" x-show="show" x-transition.opacity.duration.300ms x-cloak
                 class="glass flex items-start gap-3 px-4 py-3 ring-1 ring-inset {{ $style['classes'] }}">
                <span class="mt-0.5 inline-flex h-7 w-7 shrink-0 items-center justify-center rounded-full shadow {{ $style['iconClasses'] }}">
                    <x-outdoor-icon :name="$style['icon']" class="w-4 h-4" :stroke-width="2.4" />
                </span>
                <div class="min-w-0 flex-1">
                    <p class="text-[11px] font-bold uppercase tracking-wider opacity-70">{{ $style['label'] }}</p>
                    <p class="mt-0.5 text-sm font-medium">{{ $flash['message'] }}</p>
                </div>
                <button type="button" @click="show = false" class="shrink-0 rounded-full p-1 opacity-60 hover:opacity-100 focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-current" aria-label="Tutup pesan">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" d="M6 6l12 12M18 6 6 18" /></svg>
                </button>
            </div>
        @endforeach
    </div>
@endif
