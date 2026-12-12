@extends('frontend.layouts.app')

@section('content')
    <article class="services-section" aria-labelledby="service-title">
        <x-site::container>
            <header class="service-detail__heading">
                <x-site::button :href="route('frontend.services.index', app()->getLocale())" variant="secondary">{{ __('services.back') }}</x-site::button>
                <h1 id="service-title" class="public-page-title">{{ $pageTitle }}</h1>
                <p>{{ $service->localized('summary') }}</p>
            </header>
            <div class="service-detail__body">
                @include('frontend.pages.services.image', ['image' => $service->image, 'eager' => true])
                <p>{{ $service->localized('description') }}</p>
                @if (($address || $contactLinks) && ($cta = $service->localized('cta_label')))
                    <x-site::button href="#site-footer">{{ $cta }}</x-site::button>
                @endif
            </div>
        </x-site::container>
    </article>
@endsection
