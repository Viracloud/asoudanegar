@extends('backend.layouts.app')

@section('title', __('Dashboard'))

@section('content')
    <div class="page-heading">
        <h1>{{ __('Dashboard') }}</h1>
        <p>{{ __('Welcome, :name.', ['name' => auth()->user()->name]) }}</p>
    </div>

    <div class="row g-3">
        <div class="col-12 col-xl-7">
            @component('backend.components.dashboard-card', ['heading' => __('Website management')])
                <p class="mb-3">{{ __('Content management is not available yet. You can open the public website from here.') }}</p>
                <a class="btn-primary-custom" href="{{ route('frontend.home') }}">{{ __('View website') }}</a>
            @endcomponent
        </div>
        <div class="col-12 col-xl-5">
            @component('backend.components.dashboard-card', ['heading' => __('Your account')])
                <p class="mb-3">{{ __('Manage your profile name and password.') }}</p>
                <a class="btn btn-outline-secondary" href="{{ route('profile.edit') }}">{{ __('Open profile') }}</a>
            @endcomponent
        </div>
    </div>
@endsection
