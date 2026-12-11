<article class="service-card">
    @include('frontend.pages.services.image', ['image' => $service->image])
    <span class="service-card__number" aria-hidden="true"></span>
    <div class="service-card__body">
        @if ($homepage ?? false)
            <h3>{{ $service->localized('title') }}</h3>
        @else
            <h2>{{ $service->localized('title') }}</h2>
        @endif
        <p>{{ $service->localized('summary') }}</p>
        <x-site::button :href="route('frontend.services.show', ['locale' => app()->getLocale(), 'slug' => $service->localized('slug')])"
            class="service-card__button" :aria-label="__('services.details').' '.$service->localized('title')">{{ __('services.details') }}</x-site::button>
    </div>
</article>
