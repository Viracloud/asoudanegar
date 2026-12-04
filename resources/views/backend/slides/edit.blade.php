@extends('backend.layouts.app')
@section('title', $slide->exists ? __('hero.edit') : __('hero.create'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ $slide->exists ? __('hero.edit') : __('hero.create') }}</h1>
        <a href="{{ route('backend.slides.index') }}">{{ __('hero.title') }}</a>
    </div>

    <form class="card" method="POST" action="{{ $slide->exists ? route('backend.slides.update', $slide) : route('backend.slides.store') }}">
        @csrf
        @if ($slide->exists) @method('PUT') @endif
        <div class="card-body">
            <p>{{ __('hero.publish_hint') }}</p>
            <div class="row g-3 mb-4">
                @include('backend.slides.select', [
                    'field' => 'publish', 'value' => (int) ($slide->publication_slot !== null),
                    'options' => [0 => __('hero.draft'), 1 => __('hero.published')],
                ])
                @include('backend.components.cms-field', [
                    'field' => 'sort_order', 'label' => __('hero.fields.sort_order'), 'value' => $slide->sort_order,
                    'type' => 'number', 'maximum' => 65535,
                ])
                @foreach (['desktop_image_id' => 'cms-picker-preview--desktop', 'mobile_image_id' => 'cms-picker-preview--mobile'] as $imageField => $previewClass)
                    @include('backend.components.media-picker', [
                        'field' => $imageField, 'label' => __('hero.fields.'.$imageField), 'value' => $slide->$imageField, 'previewClass' => $previewClass,
                    ])
                @endforeach
                @include('backend.slides.select', [
                    'field' => 'alignment', 'value' => $slide->alignment, 'options' => __('hero.alignments'),
                ])
                @include('backend.components.cms-field', [
                    'field' => 'overlay', 'label' => __('hero.fields.overlay'), 'value' => $slide->overlay,
                    'type' => 'number', 'minimum' => 60, 'maximum' => 90,
                ])
            </div>
            @include('backend.components.localized-fields', [
                'record' => $slide, 'fields' => \Illuminate\Support\Arr::only(\App\Models\HeroSlide::FIELDS, ['headline', 'subtitle', 'description']),
                'fieldLabels' => __('hero.fields'),
            ])
            @foreach (['primary', 'secondary'] as $cta)
                <div class="border-top pt-3 mb-4">
                    <h2 class="h5">{{ __('hero.'.$cta) }}</h2>
                    <p class="text-muted"><bdi>{{ implode(' · ', \App\Services\PublicNavigation::ROUTES) }}</bdi> ·
                        <bdi>{{ implode(' · ', \App\Services\PublicNavigation::ANCHORS) }}</bdi> · <bdi>https://…</bdi></p>
                    <div class="row g-3 mb-3">
                        @include('backend.slides.select', [
                            'field' => $cta.'_type', 'value' => $slide->{$cta.'_type'},
                            'options' => ['' => __('hero.no_destination')] + __('navigation.types'),
                        ])
                        @include('backend.components.cms-field', [
                            'field' => $cta.'_destination', 'label' => __('hero.fields.'.$cta.'_destination'),
                            'value' => $slide->{$cta.'_destination'}, 'limit' => 2048,
                        ])
                    </div>
                    @include('backend.components.localized-fields', [
                        'record' => $slide, 'fields' => [$cta.'_label' => \App\Models\HeroSlide::FIELDS[$cta.'_label']],
                        'fieldLabels' => __('hero.fields'),
                    ])
                </div>
            @endforeach
        </div>
        <div class="card-footer"><button class="btn btn-primary">{{ __('cms.save') }}</button></div>
    </form>
    @if ($slide->exists)
        @include('backend.menus.delete', ['action' => route('backend.slides.destroy', $slide)])
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
