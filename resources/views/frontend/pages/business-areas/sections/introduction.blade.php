<section class="business-areas-introduction" aria-labelledby="business-areas-introduction-heading">
    <x-site::container>
        <div class="business-areas-introduction__layout">
            <div class="business-areas-introduction__copy">
                <p class="business-areas-eyebrow">{{ $settings->localized('business_areas_intro_eyebrow') }}</p>
                <h2 id="business-areas-introduction-heading">{{ $settings->localized('business_areas_intro_heading') }}</h2>
                <p>{{ $settings->localized('business_areas_intro_description') }}</p>
                @if ($additional = $settings->localized('business_areas_intro_additional_description'))
                    <p>{{ $additional }}</p>
                @endif
            </div>
            @php($image = $settings->businessAreasIntroImage)
            <figure class="business-areas-introduction__image">
                <x-site::responsive-image
                    :src="route('frontend.business-areas.image', ['locale' => app()->getLocale(), 'media' => $image])"
                    :width="$image->width" :height="$image->height"
                    :alt="$image->alt() ?: $settings->localized('business_areas_intro_heading')"
                    style="object-position: {{ max(0, min(100, (int) ($image->focal_x ?? 50))) }}% {{ max(0, min(100, (int) ($image->focal_y ?? 50))) }}%"
                />
            </figure>
        </div>
    </x-site::container>
</section>
