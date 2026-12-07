<div class="block mb-4">
    <a href="{{ $href }}" class="block px-3 py-2 rounded-lg text-sm {{ $active ? 'bg-primary-700 text-white font-semibold' : 'text-primary-100 hover:bg-primary-800' }}">
        {{ $slot }}
    </a>
</div>
