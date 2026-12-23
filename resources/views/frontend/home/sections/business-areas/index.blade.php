<section class="home-activities activities-slider" id="activities" aria-labelledby="activities-title" data-activities>
    <x-site::container class="activities-slider__heading">
        <div class="activities-slider__title-row">
            <h2 class="home-section-title" id="activities-title">{{ $settings->localized('activities_heading') ?? __('business-areas.title') }}</h2>
            <x-site::button class="home-button" variant="secondary" :href="route('frontend.business-areas.index', app()->getLocale())">{{ __('business-areas.back') }}</x-site::button>
        </div>
        @if ($intro = $settings->localized('activities_intro'))
            <p class="business-area-intro">{{ $intro }}</p>
        @endif
    </x-site::container>
    <x-site::container class="activities-slider__track" id="activities-track" role="group" aria-labelledby="activities-title">
        @foreach ($areas as $area)
            <article class="activities-slider__slide" id="activity-slide-{{ $loop->iteration }}">
                @include('frontend.pages.business-areas.image', ['image' => $area->primaryImage])
                <div class="activities-slider__caption">
                    <div class="activities-slider__copy">
                        <h3 class="content-preview content-preview--2">{{ $area->localized('title') }}</h3>
                        <x-site::content-preview :summary="$area->localized('summary')" :description="$area->localized('description')" />
                    </div>
                    <x-site::button class="home-button" variant="overlay" :href="route('frontend.business-areas.show', ['locale' => app()->getLocale(), 'slug' => $area->localized('slug')])"
                        :aria-label="__('frontend.read_more').' '.$area->localized('title')">{{ __('frontend.read_more') }}</x-site::button>
                </div>
            </article>
        @endforeach
    </x-site::container>
    @if ($areas->count() > 1)
        <div class="activities-slider__controls" data-activity-controls hidden role="group" aria-label="{{ __('hero.carousel') }}">
            @foreach ($areas as $area)
                <button type="button" class="activities-slider__dot" data-activity-dot aria-controls="activity-slide-{{ $loop->iteration }}"
                    aria-label="{{ $area->localized('title') }}"><span aria-hidden="true"></span></button>
            @endforeach
        </div>
    @endif
</section>
