<section class="services-section services-section--home" id="services" aria-labelledby="services-title">
    <x-site::container>
        <header class="services-heading">
            <div class="services-heading__content">
                <x-site::section-heading :title="$settings->localized('services_heading') ?? __('services.title')" id="services-title" />
                @if ($intro = $settings->localized('services_intro'))
                    <p>{{ $intro }}</p>
                @endif
            </div>
            <x-site::button :href="route('frontend.services.index', app()->getLocale())" variant="secondary" class="services-heading__all">{{ __('services.back') }}</x-site::button>
        </header>
        <div class="services-grid">
            @foreach ($services as $service)
                @include('frontend.home.sections.services.card', ['homepage' => true])
            @endforeach
        </div>
    </x-site::container>
</section>
