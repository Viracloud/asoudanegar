<figure class="page-cover">
    @if ($pageCover['image'])
        <img src="{{ $pageCover['image']['src'] }}"
            @if ($pageCover['image']['srcset'] ?? null) srcset="{{ $pageCover['image']['srcset'] }}" sizes="100vw" @endif
            width="{{ $pageCover['image']['width'] }}" height="{{ $pageCover['image']['height'] }}" alt="" aria-hidden="true"
            fetchpriority="high"
            style="object-position: {{ $pageCover['image']['focal_x'] }}% {{ $pageCover['image']['focal_y'] }}%">
        @if ($pageCover['image']['caption'] ?? null)
            <figcaption>{{ $pageCover['image']['caption'] }}</figcaption>
        @endif
    @endif
    <div class="page-cover__content">
        <x-site::container>
            <div class="page-cover__group">
                <div class="page-cover__copy">
                    <h1 id="page-heading">{{ $pageCover['title'] }}</h1>
                    @if ($pageCover['subtitle'])
                        <p>{{ $pageCover['subtitle'] }}</p>
                    @endif
                </div>
                @include('frontend.partials.page-breadcrumb', ['breadcrumbs' => $pageCover['breadcrumbs']])
            </div>
        </x-site::container>
    </div>
</figure>
