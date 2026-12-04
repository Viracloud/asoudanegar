@extends('frontend.layouts.app')

@section('content')
    @if ($slides)
        @include('frontend.home.sections.hero.index')
    @else
    <section class="home-intro" aria-labelledby="intro-title">
        <x-site::container class="home-intro__inner">
            <div class="home-intro__copy">
                <p class="home-intro__sector">{{ __('frontend.sector') }}</p>
                <h1 id="intro-title">{{ $companyName }}</h1>
                @if ($slogan = $settings->localized('slogan'))
                    <p class="home-intro__slogan">{{ $slogan }}</p>
                @endif
                @if ($description = $settings->localized('description'))
                    <p class="home-intro__description">{{ $description }}</p>
                @endif
                <div class="home-intro__actions">
                    <x-site::button href="#activities">{{ __('frontend.activities') }}</x-site::button>
                    @if ($address || $contactLinks)
                        <x-site::button href="#site-footer" variant="secondary">{{ __('frontend.contact') }}</x-site::button>
                    @endif
                </div>
            </div>
            <figure class="industry-image">
                <x-site::responsive-image
                    :src="asset('assets/frontend/images/industry-1200.jpg')"
                    :srcset="asset('assets/frontend/images/industry-600.jpg').' 600w, '.asset('assets/frontend/images/industry-1200.jpg').' 1200w'"
                    sizes="(min-width: 80rem) 560px, (min-width: 48rem) 46vw, 92vw"
                    width="1200"
                    height="800"
                    :alt="__('frontend.photo_alt')"
                    priority
                />
                <figcaption>{{ __('frontend.photo_caption') }}</figcaption>
            </figure>
        </x-site::container>
    </section>
    @endif
    @if ($about)
        @include('frontend.home.sections.about')
    @endif
    <section class="home-activities" id="activities" aria-labelledby="activities-title">
        <x-site::container>
            <x-site::section-heading :title="__('frontend.activities')" id="activities-title" />
            <div class="activity-grid">
                @foreach (['manufacturing', 'import', 'export'] as $activity)
                    <x-site::information-card :title="__('frontend.'.$activity)" />
                @endforeach
            </div>
        </x-site::container>
    </section>
@endsection
