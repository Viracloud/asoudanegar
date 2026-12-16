<figure @class(['page-cover', 'page-cover--about' => isset($pageBanner)])>
    @if ($pageBannerImage ?? null)
        <img src="{{ route('frontend.about.image', ['locale' => app()->getLocale(), 'media' => $pageBannerImage]) }}"
            width="{{ $pageBannerImage->width }}" height="{{ $pageBannerImage->height }}" alt="" fetchpriority="high"
            style="object-position: {{ max(0, min(100, (int) ($pageBannerImage->focal_x ?? 50))) }}% {{ max(0, min(100, (int) ($pageBannerImage->focal_y ?? 50))) }}%">
    @elseif ($pageCover ?? null)
        <img src="{{ route('frontend.branding.image', ['locale' => app()->getLocale(), 'kind' => 'page-cover']) }}"
            width="{{ $pageCover->width }}" height="{{ $pageCover->height }}" alt="" fetchpriority="high"
            style="object-position: {{ (int) $pageCover->focal_x }}% {{ (int) $pageCover->focal_y }}%">
    @else
        <img src="{{ asset('assets/frontend/images/industry-1200.jpg') }}"
            srcset="{{ asset('assets/frontend/images/industry-600.jpg') }} 600w, {{ asset('assets/frontend/images/industry-1200.jpg') }} 1200w"
            sizes="100vw" width="1200" height="800" alt="" fetchpriority="high">
        <figcaption>{{ __('frontend.photo_caption') }}</figcaption>
    @endif
    @if (isset($pageBanner))
        <div class="about-banner__content">
            <x-site::container>
                <div class="about-banner__group">
                    <div class="about-banner__copy">
                        <h1 id="page-heading">{{ $pageBanner['title'] }}</h1>
                        @if ($pageBanner['subtitle'])
                            <p>{{ $pageBanner['subtitle'] }}</p>
                        @endif
                    </div>
                    @include('frontend.partials.page-breadcrumb', ['aboutBanner' => true])
                </div>
            </x-site::container>
        </div>
    @endif
</figure>
