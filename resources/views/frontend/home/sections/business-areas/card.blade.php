<article class="about-company__split business-area-row">
    <div class="about-company__copy">
        @if (($heading ?? 'h2') === 'h3')
            <h3>{{ $area->localized('title') }}</h3>
        @else
            <h2>{{ $area->localized('title') }}</h2>
        @endif
        <p class="about-company__lead">{{ $area->localized('summary') }}</p>
        <x-site::button :href="route('frontend.business-areas.show', ['locale' => app()->getLocale(), 'slug' => $area->localized('slug')])" variant="secondary"
            :aria-label="__('business-areas.details').' '.$area->localized('title')">{{ __('business-areas.details') }}</x-site::button>
    </div>
    @include('frontend.pages.business-areas.image', ['image' => $area->primaryImage])
</article>
