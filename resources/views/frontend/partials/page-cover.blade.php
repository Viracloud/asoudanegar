<figure class="page-cover">
    @if ($pageCover ?? null)
        <img src="{{ route('frontend.branding.image', ['locale' => app()->getLocale(), 'kind' => 'page-cover']) }}"
            width="{{ $pageCover->width }}" height="{{ $pageCover->height }}" alt="" fetchpriority="high"
            style="object-position: {{ (int) $pageCover->focal_x }}% {{ (int) $pageCover->focal_y }}%">
    @else
        <img src="{{ asset('assets/frontend/images/industry-1200.jpg') }}"
            srcset="{{ asset('assets/frontend/images/industry-600.jpg') }} 600w, {{ asset('assets/frontend/images/industry-1200.jpg') }} 1200w"
            sizes="100vw" width="1200" height="800" alt="" fetchpriority="high">
        <figcaption>{{ __('frontend.photo_caption') }}</figcaption>
    @endif
</figure>
