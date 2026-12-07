@props([
    'steps' => [],
])

@php
    // $steps: [['label' => ..., 'note' => ..., 'state' => 'done'|'current'|'todo'], ...]
    $steps = collect($steps)->values();
@endphp

<ol {{ $attributes->merge(['class' => 'relative space-y-5 ps-0']) }}>
    <span class="trail-line" aria-hidden="true"></span>

    @foreach ($steps as $step)
        @php
            $state = $step['state'] ?? 'todo';
            $icon = match (true) {
                $state === 'done' => 'cek',
                $state === 'current' => 'kompas',
                default => 'gunung',
            };
        @endphp
        <li class="relative flex items-start gap-4">
            <span class="trail-marker {{ $state === 'done' ? 'is-done' : ($state === 'current' ? 'is-current' : '') }}" aria-hidden="true">
                <x-outdoor-icon :name="$icon" class="w-4 h-4" :stroke-width="2.4" />
            </span>

            <div class="glass lift min-w-0 flex-1 px-4 py-3 {{ $state === 'current' ? 'ring-2 ring-dusk-400/60' : '' }}">
                <div class="flex flex-wrap items-center justify-between gap-x-3 gap-y-1">
                    <p class="font-display font-bold text-mountain-900 dark:text-white">
                        {{ $step['label'] ?? '' }}
                    </p>
                    @if (! empty($step['badge']))
                        <span class="text-[10px] font-bold uppercase tracking-wider text-mountain-500 dark:text-mist-400">
                            {{ $step['badge'] }}
                        </span>
                    @endif
                </div>
                @if (! empty($step['note']))
                    <p class="mt-0.5 text-sm text-mountain-600 dark:text-mist-300">{{ $step['note'] }}</p>
                @endif
            </div>
        </li>
    @endforeach
</ol>
