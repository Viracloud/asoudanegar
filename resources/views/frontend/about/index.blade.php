@extends('frontend.layouts.app')

@section('content')
    <article class="about-company about-company--page" aria-labelledby="about-title">
        <x-site::container>
            <div class="about-company__split">
                <div class="about-company__copy">
                    <p class="about-company__eyebrow">{{ $about->localized('eyebrow') }}</p>
                    <h1 id="about-title" class="public-page-title">{{ $about->localized('heading') }}</h1>
                    <p class="about-company__lead">{{ $about->localized('introduction') }}</p>
                </div>
                @if ($about->primaryImage)
                    <figure class="about-company__image">
                        @include('frontend.about.image', ['image' => $about->primaryImage, 'eager' => true])
                    </figure>
                @endif
            </div>
            <div @class(['about-company__body', 'about-company__split' => $about->secondaryImage])>
                <p class="about-company__description">{{ $about->localized('description') }}</p>
                @if ($about->secondaryImage)
                    <figure class="about-company__image">
                        @include('frontend.about.image', ['image' => $about->secondaryImage])
                    </figure>
                @endif
            </div>
            @include('frontend.about.principles', ['headingLevel' => 'h2'])
        </x-site::container>
    </article>
@endsection
