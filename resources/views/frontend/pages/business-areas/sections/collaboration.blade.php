<section class="business-areas-collaboration" aria-labelledby="business-areas-collaboration-heading">
    <x-site::container>
        <div class="business-areas-collaboration__card">
            <div class="business-areas-collaboration__copy">
                <p class="business-areas-eyebrow">{{ __('business-areas.collaboration_eyebrow') }}</p>
                <h2 id="business-areas-collaboration-heading">{{ $settings->localized('business_areas_collaboration_heading') }}</h2>
                <p>{{ $settings->localized('business_areas_collaboration_description') }}</p>
                <div class="business-areas-collaboration__actions">
                    <x-site::button :href="route($settings->business_areas_collaboration_primary_destination, ['locale' => app()->getLocale()])">
                        {{ $settings->localized('business_areas_collaboration_primary_label') }}
                    </x-site::button>
                    @if ($secondaryDestination = $settings->businessAreasCollaborationSecondaryDestination())
                        <x-site::button variant="secondary"
                            :href="route($secondaryDestination, ['locale' => app()->getLocale()])">
                            {{ $settings->localized('business_areas_collaboration_secondary_label') }}
                        </x-site::button>
                    @endif
                </div>
            </div>
            @if ($businessAreasCollaborationImage)
                <figure class="business-areas-collaboration__image">
                    <x-site::responsive-image
                        :src="route('frontend.business-areas.image', ['locale' => app()->getLocale(), 'media' => $businessAreasCollaborationImage])"
                        :width="$businessAreasCollaborationImage->width" :height="$businessAreasCollaborationImage->height"
                        :alt="$businessAreasCollaborationImage->alt() ?: $settings->localized('business_areas_collaboration_heading')"
                        style="object-position: {{ max(0, min(100, (int) ($businessAreasCollaborationImage->focal_x ?? 50))) }}% {{ max(0, min(100, (int) ($businessAreasCollaborationImage->focal_y ?? 50))) }}%"
                    />
                </figure>
            @endif
        </div>
    </x-site::container>
</section>
