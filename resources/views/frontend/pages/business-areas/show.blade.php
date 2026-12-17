@extends('frontend.layouts.app')

@section('content')
    <article class="business-area-detail" aria-labelledby="business-area-overview-heading">
        <x-site::container>
            <div class="business-area-detail__layout">
                @include('frontend.pages.business-areas.partials.detail-main')
                @include('frontend.pages.business-areas.partials.detail-sidebar')
            </div>
        </x-site::container>
    </article>

    @if ($businessAreasCollaborationVisible)
        @include('frontend.pages.business-areas.sections.collaboration')
    @endif
@endsection
