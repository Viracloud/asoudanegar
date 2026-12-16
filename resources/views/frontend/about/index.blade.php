@extends('frontend.layouts.app')

@section('content')
    <article class="about-page" aria-labelledby="page-heading">
        @if ($aboutSections['introduction'])
            @include('frontend.about.sections.introduction')
        @endif

        @if ($aboutSections['principles'])
            @include('frontend.about.sections.mission-vision-values')
        @endif

        @if ($aboutSections['why'])
            @include('frontend.about.sections.why')
        @endif

        @if ($aboutSections['statistics'])
            @include('frontend.about.sections.statistics')
        @endif

        @if ($aboutSections['collaboration'])
            @include('frontend.about.sections.collaboration')
        @endif
    </article>
@endsection
