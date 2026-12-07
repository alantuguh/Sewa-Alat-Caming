@props([
    'sheen' => true,
    'lift' => false,
    'pad' => 'p-5',
    'wash' => null,
])

<div {{ $attributes->merge([
    'class' => 'glass ' . ($sheen ? 'sheen ' : '') . ($lift ? 'lift ' : '') . ($pad) . ($wash ? ' ' . $wash : ''),
]) }}>
    {{ $slot }}
</div>
