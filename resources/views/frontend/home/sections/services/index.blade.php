<section class="services-section services-section--home" id="services" aria-labelledby="services-title">
    <x-site::container>
        <header class="services-heading">
            <div class="services-heading__content">
                <x-site::section-heading :title="$settings->localized('services_heading') ?? __('services.title')" id="services-title" />
                @if ($intro = $settings->localized('services_intro'))
                    <p class="services-heading__intro">{{ $intro }}</p>
                @endif
            </div>
        </header>
        <div class="services-grid">
            @foreach ($services as $service)
                @include('frontend.home.sections.services.card', ['homepage' => true])
            @endforeach
        </div>
        <div class="services-section__actions">
            <x-site::button class="home-button" :href="route('frontend.services.index', app()->getLocale())" variant="secondary">{{ __('services.back') }}</x-site::button>
        </div>
    </x-site::container>
</section>
