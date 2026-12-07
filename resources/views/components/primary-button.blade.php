<button {{ $attributes->merge(['type' => 'submit', 'class' => 'btn btn-primary inline-flex items-center px-5 py-2.5']) }}>
    {{ $slot }}
</button>
