@props(['for' => null, 'value' => null])

<label {{ $attributes->merge(['for' => $for, 'class' => 'block text-sm font-semibold text-mountain-700 dark:text-mist-200']) }}>{{ trim((string) $slot) !== '' ? $slot : $value }}</label>
