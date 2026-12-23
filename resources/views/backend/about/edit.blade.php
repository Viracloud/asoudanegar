@extends('backend.layouts.app')
@section('title', __('about.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ __('about.title') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('backend.about.preview') }}">{{ __('about.preview') }}</a>
    </div>

    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ route('backend.about.update') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('cms.form.edit', ['item' => __('about.title')])])
        <div class="card-body">
            <div data-about-tabs>
                <div class="about-editor-tabs mb-4" data-about-tab-list aria-label="{{ __('about.title') }}" hidden>
                    @foreach (['banner', 'introduction', 'principles', 'why', 'statistics', 'collaboration', 'seo'] as $tab)
                        <button class="cms-tab" type="button" id="about-tab-{{ $tab }}" aria-controls="about-panel-{{ $tab }}">
                            {{ __('about.sections.'.$tab) }}
                        </button>
                    @endforeach
                </div>

                <section id="about-panel-banner" data-about-panel>
                    @include('backend.about.sections.banner')
                </section>
                <section id="about-panel-introduction" data-about-panel>
                    @include('backend.about.sections.introduction')
                </section>
                <section id="about-panel-principles" data-about-panel>
                    @include('backend.about.sections.mission-vision-values')
                </section>
                <section id="about-panel-why" data-about-panel>
                    @include('backend.about.sections.why')
                </section>
                <section id="about-panel-statistics" data-about-panel>
                    @include('backend.about.sections.statistics')
                </section>
                <section id="about-panel-collaboration" data-about-panel>
                    @include('backend.about.sections.collaboration')
                </section>
                <section id="about-panel-seo" data-about-panel>
                    @include('backend.about.sections.seo')
                </section>
            </div>
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
