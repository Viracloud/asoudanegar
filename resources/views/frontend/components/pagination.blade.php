@if ($paginator->hasPages())
    <nav class="site-pagination" aria-label="{{ $paginationLabel ?? __('business-areas.pages') }}">
        @if (!$paginator->onFirstPage())
            <x-site::button :href="$paginator->previousPageUrl()" variant="secondary" rel="prev">{{ $previousLabel ?? __('pagination.previous') }}</x-site::button>
        @endif
        @if ($paginator->hasMorePages())
            <x-site::button :href="$paginator->nextPageUrl()" variant="secondary" rel="next">{{ $nextLabel ?? __('pagination.next') }}</x-site::button>
        @endif
    </nav>
@endif
