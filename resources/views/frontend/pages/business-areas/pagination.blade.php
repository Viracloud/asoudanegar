@if ($paginator->hasPages())
    <nav class="business-area-pagination" aria-label="{{ __('business-areas.pages') }}">
        @if (!$paginator->onFirstPage())
            <x-site::button :href="$paginator->previousPageUrl()" variant="secondary" rel="prev">{{ __('business-areas.previous') }}</x-site::button>
        @endif
        @if ($paginator->hasMorePages())
            <x-site::button :href="$paginator->nextPageUrl()" variant="secondary" rel="next">{{ __('business-areas.next') }}</x-site::button>
        @endif
    </nav>
@endif
