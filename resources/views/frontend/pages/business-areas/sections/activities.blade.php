<section class="business-areas-listing" aria-labelledby="business-areas-listing-heading">
    <x-site::container>
        <header class="business-areas-listing__heading">
            <p class="business-areas-eyebrow">{{ $settings->localized('activities_list_eyebrow') ?: __('business-areas.list_eyebrow') }}</p>
            <h2 id="business-areas-listing-heading">{{ $settings->localized('activities_list_heading') ?: __('business-areas.list_heading') }}</h2>
            @if ($description = $settings->localized('activities_list_intro'))
                <p>{{ $description }}</p>
            @endif
        </header>

        @if ($areas->isNotEmpty())
            <div class="business-areas-listing__grid">
                @foreach ($areas as $area)
                    @include('frontend.pages.business-areas.partials.activity-card', ['area' => $area])
                @endforeach
            </div>
            {{ $areas->links('frontend.components.pagination', [
                'previousLabel' => __('business-areas.previous'), 'nextLabel' => __('business-areas.next'),
            ]) }}
        @else
            <p class="business-areas-listing__empty">{{ __('business-areas.empty') }}</p>
        @endif
    </x-site::container>
</section>
