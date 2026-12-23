@extends('frontend.layouts.app')

@section('content')
    <article class="service-detail" aria-labelledby="page-heading">
        <x-site::container>
            <div class="service-detail__layout">
                @include('frontend.pages.services.partials.detail-main')
                @include('frontend.pages.services.partials.detail-sidebar')
            </div>
        </x-site::container>
    </article>
@endsection
