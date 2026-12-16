@extends('frontend.layouts.app')

@section('content')
    @if ($businessAreasIntroductionReady)
        @include('frontend.pages.business-areas.sections.introduction')
    @endif

    @include('frontend.pages.business-areas.sections.activities')

    @if ($businessAreasCollaborationReady)
        @include('frontend.pages.business-areas.sections.collaboration')
    @endif
@endsection
