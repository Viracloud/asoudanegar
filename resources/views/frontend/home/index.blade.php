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
                    <x-site::button :href="route('frontend.contact', ['locale' => app()->getLocale()])" variant="secondary">{{ __('frontend.contact') }}</x-site::button>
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
    @if ($areas->isNotEmpty())
        @include('frontend.home.sections.business-areas.index')
    @else
        <span id="activities"></span>
    @endif
    @if ($services->isNotEmpty())
        @include('frontend.home.sections.services.index')
    @endif
    @if ($products->isNotEmpty())
        @include('frontend.home.sections.products')
    @endif
    @if ($qualityItems->isNotEmpty())
        @include('frontend.home.sections.quality.index')
    @endif
    @if ($updates)
        @include('frontend.home.sections.updates')
    @endif
@endsection
