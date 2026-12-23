<nav class="page-breadcrumb" aria-label="{{ __('frontend.breadcrumb') }}">
    <ol>
        @foreach ($breadcrumbs as $breadcrumb)
            <li>
                @if (! $loop->last && isset($breadcrumb['url']))
                    <a href="{{ $breadcrumb['url'] }}">{{ $breadcrumb['label'] }}</a>
                @else
                    <span aria-current="page">{{ $breadcrumb['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>
