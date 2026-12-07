@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Pagination Navigation" class="flex justify-between">
        {{-- Previous Page Link --}}
        @if ($paginator->onFirstPage())
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-mountain-400 bg-white/50 border border-white/50 cursor-default leading-5 rounded-xl dark:text-mist-400 dark:bg-white/10 dark:border-white/10">
                {!! __('pagination.previous') !!}
            </span>
        @else
            <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-mountain-700 bg-white/60 border border-white/50 leading-5 rounded-xl hover:text-pine-700 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-white/10 dark:border-white/10 dark:text-mist-200 dark:focus:border-blue-700 dark:active:bg-gray-700 dark:active:text-gray-300">
                {!! __('pagination.previous') !!}
            </a>
        @endif

        {{-- Next Page Link --}}
        @if ($paginator->hasMorePages())
            <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-mountain-700 bg-white/60 border border-white/50 leading-5 rounded-xl hover:text-pine-700 focus:outline-none focus:ring ring-gray-300 focus:border-blue-300 active:bg-gray-100 active:text-gray-700 transition ease-in-out duration-150 dark:bg-white/10 dark:border-white/10 dark:text-mist-200 dark:focus:border-blue-700 dark:active:bg-gray-700 dark:active:text-gray-300">
                {!! __('pagination.next') !!}
            </a>
        @else
            <span class="relative inline-flex items-center px-4 py-2 text-sm font-medium text-mountain-400 bg-white/50 border border-white/50 cursor-default leading-5 rounded-xl dark:text-mist-400 dark:bg-white/10 dark:border-white/10">
                {!! __('pagination.next') !!}
            </span>
        @endif
    </nav>
@endif
