@extends('frontend.layouts.app')

@section('content')
    <article class="about-company about-company--page" aria-labelledby="area-title">
        <x-site::container>
            <div class="about-company__split">
                <div class="about-company__copy">
                    <h1 id="area-title" class="public-page-title">{{ $pageTitle }}</h1>
                    <p class="about-company__lead">{{ $area->localized('summary') }}</p>
                </div>
                @include('frontend.pages.business-areas.image', ['image' => $area->primaryImage, 'eager' => true])
            </div>
            <div @class(['about-company__body', 'about-company__split' => $area->secondaryImage])>
                <p class="about-company__description">{{ $area->localized('description') }}</p>
                @include('frontend.pages.business-areas.image', ['image' => $area->secondaryImage])
            </div>
            <div class="site-pagination">
                <x-site::button :href="route('frontend.business-areas.index', app()->getLocale())" variant="secondary">{{ __('business-areas.back') }}</x-site::button>
            </div>
        </x-site::container>
    </article>
@endsection
