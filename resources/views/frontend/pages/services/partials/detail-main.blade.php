<div class="service-detail__main">
    @if ($summary = $service->localized('summary'))
        <section class="service-detail__introduction" aria-labelledby="service-overview-heading">
            <h2 id="service-overview-heading">{{ __('services.overview') }}</h2>
            <p class="service-detail__summary">{{ $summary }}</p>
        </section>
    @endif

    @include('frontend.pages.services.image', [
        'image' => $service->image,
        'eager' => true,
        'figureClass' => 'service-detail__hero',
        'fallbackAlt' => $pageTitle,
    ])

    @if ($description = $service->localized('description'))
        <p class="service-detail__description">{{ $description }}</p>
    @endif

    <div class="service-detail__actions">
        <x-site::button :href="route('frontend.services.index', ['locale' => app()->getLocale()])" variant="secondary">
            {{ __('services.back') }}
        </x-site::button>
        @if (($address || $contactLinks) && ($cta = $service->localized('cta_label')))
            <x-site::button href="#site-footer">{{ $cta }}</x-site::button>
        @endif
    </div>
</div>
