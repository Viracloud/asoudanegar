@extends('backend.layouts.app')

@section('title', __('backend.dashboard'))

@section('content')
    <div class="page-heading">
        <h1>{{ __('backend.dashboard') }}</h1>
        <p>{{ __('backend.welcome', ['name' => auth()->user()->name]) }}</p>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            @component('backend.components.dashboard-card', ['heading' => __('backend.website_management')])
                <p class="mb-3">{{ __('backend.content_pending') }}</p>
                <a class="btn-primary-custom" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">{{ __('backend.view_website') }}</a>
            @endcomponent
        </div>
        <div class="col-12 col-xl-5">
            @component('backend.components.dashboard-card', ['heading' => __('backend.your_account')])
                <p class="mb-3">{{ __('backend.manage_account') }}</p>
                <a class="btn btn-outline-secondary" href="{{ route('profile.edit') }}">{{ __('backend.open_profile') }}</a>
            @endcomponent
        </div>
    </div>
@endsection
