@extends('frontend.layouts.app')

@section('content')
    <section class="home-activities" aria-labelledby="activities-title">
        <x-site::container>
            <header class="public-page-heading">
                <h1 id="activities-title">{{ $pageTitle }}</h1>
                @if ($intro = $settings->localized('activities_intro'))
                    <p class="business-area-intro">{{ $intro }}</p>
                @endif
            </header>
            @forelse ($areas as $area)
                @include('frontend.home.sections.business-areas.card')
            @empty
                <p>{{ __('business-areas.empty') }}</p>
            @endforelse
            {{ $areas->links('frontend.components.pagination', [
                'previousLabel' => __('business-areas.previous'), 'nextLabel' => __('business-areas.next'),
            ]) }}
        </x-site::container>
    </section>
@endsection
