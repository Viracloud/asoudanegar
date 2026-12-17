<aside class="service-detail__sidebar" aria-labelledby="service-sidebar-heading">
    <nav aria-labelledby="service-sidebar-heading">
        <h2 id="service-sidebar-heading">{{ $servicesHeading }}</h2>
        <ul class="service-detail__links">
            @foreach ($publishedServices as $publishedService)
                <li class="service-detail__link-item">
                    <a href="{{ route('frontend.services.show', [
                        'locale' => app()->getLocale(),
                        'slug' => $publishedService->localized('slug'),
                    ]) }}" @if ($publishedService->is($service)) aria-current="page" @endif>
                        {{ $publishedService->localized('title') ?: __('services.title') }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>
</aside>
