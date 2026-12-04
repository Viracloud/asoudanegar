<section class="home-activities" id="activities" aria-labelledby="activities-title">
    <x-site::container>
        <x-site::section-heading :title="$settings->localized('activities_heading') ?? __('business-areas.title')" id="activities-title" />
        @if ($intro = $settings->localized('activities_intro'))
            <p class="business-area-intro">{{ $intro }}</p>
        @endif
        @foreach ($areas as $area)
            @include('frontend.home.sections.business-areas.card', ['heading' => 'h3'])
        @endforeach
        <x-site::button :href="route('frontend.business-areas.index', app()->getLocale())" variant="secondary">{{ __('business-areas.back') }}</x-site::button>
    </x-site::container>
</section>
