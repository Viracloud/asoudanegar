<article class="service-card">
    @include('frontend.pages.services.image', ['image' => $service->image, 'numbered' => true])
    <div class="service-card__body preview-card__body">
        @if ($homepage ?? false)
            <h3><span class="content-preview content-preview--2">{{ $service->localized('title') }}</span></h3>
        @else
            <h2><span class="content-preview content-preview--2">{{ $service->localized('title') }}</span></h2>
        @endif
        <x-site::content-preview :summary="$service->localized('summary')" :description="$service->localized('description')" :lines="($homepage ?? false) ? 3 : 4" />
        <x-site::button :href="route('frontend.services.show', ['locale' => app()->getLocale(), 'slug' => $service->localized('slug')])"
            :class="($homepage ?? false) ? 'preview-card__action home-button' : 'preview-card__action service-card__button'"
            :aria-label="__('frontend.read_more').' '.$service->localized('title')">{{ __('frontend.read_more') }}</x-site::button>
    </div>
</article>
