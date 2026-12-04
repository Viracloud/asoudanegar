@extends('frontend.layouts.app')

@section('content')
    <section class="home-activities" aria-labelledby="activities-title">
        <x-site::container>
            <h1 id="activities-title">{{ $pageTitle }}</h1>
            @if ($intro = $settings->localized('activities_intro'))
                <p class="business-area-intro">{{ $intro }}</p>
            @endif
            @forelse ($areas as $area)
                @include('frontend.home.sections.business-areas.card')
            @empty
                <p>{{ __('business-areas.empty') }}</p>
            @endforelse
            {{ $areas->links('frontend.pages.business-areas.pagination') }}
        </x-site::container>
    </section>
@endsection
