@props([
    'role' => null,
])

@php
    $role = $role ?? optional(auth()->user())->role;
    $key = $role?->value ?? 'user';

    $style = match ($key) {
        'admin' => [
            'label' => 'Admin',
            'classes' => 'bg-dusk-500 text-mountain-900 ring-dusk-600/40 shadow-md shadow-dusk-500/30',
            'icon' => 'perisai',
        ],
        'staff' => [
            'label' => 'Staff',
            'classes' => 'bg-pine-700 text-white ring-pine-600/40 shadow-md shadow-pine-700/30',
            'icon' => 'carrier',
        ],
        default => [
            'label' => 'Pengguna',
            'classes' => 'bg-glacier-500 text-mountain-900 ring-glacier-600/40 shadow-md shadow-glacier-500/30',
            'icon' => 'pengguna',
        ],
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1.5 rounded-full px-3 py-1 text-[11px] font-bold uppercase tracking-wider ring-1 ring-inset ' . $style['classes']]) }}>
    <x-outdoor-icon :name="$style['icon']" class="h-3.5 w-3.5" :stroke-width="2.4" />
    {{ $style['label'] }}
</span>
