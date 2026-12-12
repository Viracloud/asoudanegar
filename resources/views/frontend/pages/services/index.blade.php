@extends('frontend.layouts.app')

@section('content')
    <section class="services-section" aria-labelledby="services-title">
        <x-site::container>
            <header class="services-heading public-page-heading">
                <div class="services-heading__content">
                    <h1 id="services-title">{{ $pageTitle }}</h1>
                    @if ($intro = $settings->localized('services_intro'))
                        <p>{{ $intro }}</p>
                    @endif
                </div>
            </header>
            <div class="services-grid">
                @forelse ($services as $service)
                    @include('frontend.home.sections.services.card')
                @empty
                    <p>{{ __('services.empty') }}</p>
                @endforelse
            </div>
            {{ $services->links('frontend.components.pagination', ['paginationLabel' => __('services.pages')]) }}
        </x-site::container>
    </section>
@endsection
