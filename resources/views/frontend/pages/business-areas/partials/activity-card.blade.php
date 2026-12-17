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
    <div class="business-area-card__body preview-card__body">
        <h3 class="content-preview content-preview--2">{{ $area->localized('title') }}</h3>
        <x-site::content-preview :summary="$area->localized('summary')" :description="$area->localized('description')" :lines="4" />
        <x-site::button class="business-area-card__details preview-card__action"
            :href="route('frontend.business-areas.show', ['locale' => app()->getLocale(), 'slug' => $area->localized('slug')])"
            :aria-label="__('frontend.read_more').' '.$area->localized('title')">
            {{ __('frontend.read_more') }}
        </x-site::button>
    </div>
</article>
