<article class="business-area-card">
    @if ($area->primaryImage)
        <figure class="business-area-card__image">
            <x-site::responsive-image
                :src="route('frontend.business-areas.image', ['locale' => app()->getLocale(), 'media' => $area->primaryImage])"
                :width="$area->primaryImage->width" :height="$area->primaryImage->height"
                :alt="$area->primaryImage->alt() ?: $area->localized('title')"
                style="object-position: {{ max(0, min(100, (int) ($area->primaryImage->focal_x ?? 50))) }}% {{ max(0, min(100, (int) ($area->primaryImage->focal_y ?? 50))) }}%"
            />
        </figure>
    @endif
    <div class="business-area-card__body">
        <h3>{{ $area->localized('title') }}</h3>
        @if ($summary = $area->localized('summary'))
            <p>{{ $summary }}</p>
        @endif
        <x-site::button class="business-area-card__details"
            :href="route('frontend.business-areas.show', ['locale' => app()->getLocale(), 'slug' => $area->localized('slug')])"
            :aria-label="__('business-areas.details').' '.$area->localized('title')">
            {{ __('business-areas.details') }}
        </x-site::button>
    </div>
</article>
