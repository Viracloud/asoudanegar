<div class="business-area-detail__main">
    <section class="business-area-detail__introduction" aria-labelledby="business-area-overview-heading">
        <h2 id="business-area-overview-heading">{{ __('business-areas.activity_overview') }}</h2>
        <p class="business-area-detail__summary">{{ $area->localized('summary') }}</p>
    </section>

    @include('frontend.pages.business-areas.image', [
        'image' => $area->primaryImage,
        'eager' => true,
        'figureClass' => 'business-area-detail__hero',
        'fallbackAlt' => $area->localized('title'),
    ])

    @if ($area->localized('description'))
        <div class="business-area-detail__description">
            <p>{{ $area->localized('description') }}</p>
        </div>
    @endif

    @include('frontend.pages.business-areas.image', [
        'image' => $area->secondaryImage,
        'figureClass' => 'business-area-detail__secondary-image',
        'fallbackAlt' => $area->localized('title'),
    ])

    <div class="business-area-detail__actions">
        <x-site::button :href="route('frontend.business-areas.index', ['locale' => app()->getLocale()])" variant="secondary">
            {{ __('business-areas.back') }}
        </x-site::button>
    </div>
</div>
