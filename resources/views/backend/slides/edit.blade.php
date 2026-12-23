@extends('backend.layouts.app')
@section('title', $slide->exists ? __('hero.edit') : __('hero.create'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ __('hero.title') }}</h1>
        <a href="{{ route('backend.slides.index') }}">{{ __('hero.title') }}</a>
    </div>

    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ $slide->exists ? route('backend.slides.update', $slide) : route('backend.slides.store') }}">
        @csrf
        @if ($slide->exists) @method('PUT') @endif
        @include('backend.components.form-heading', ['title' => $slide->exists ? __('hero.edit') : __('hero.create')])
        <div class="card-body">
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <p>{{ __('hero.publish_hint') }}</p>
                <div class="row g-3">
                @include('backend.slides.select', [
                    'field' => 'publish', 'value' => (int) ($slide->publication_slot !== null),
                    'options' => [0 => __('hero.draft'), 1 => __('hero.published')],
                ])
                @include('backend.components.cms-field', [
                    'field' => 'sort_order', 'label' => __('hero.fields.sort_order'), 'value' => $slide->sort_order,
                    'type' => 'number', 'maximum' => 65535,
                ])
                @include('backend.slides.select', [
                    'field' => 'alignment', 'value' => $slide->alignment, 'options' => __('hero.alignments'),
                ])
                @include('backend.components.cms-field', [
                    'field' => 'overlay', 'label' => __('hero.fields.overlay'), 'value' => $slide->overlay,
                    'type' => 'number', 'minimum' => 60, 'maximum' => 90,
                ])
                </div>
            </section>
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('hero.images') }}</h2>
                <p class="text-muted">{{ __('hero.images_hint') }}</p>
                <div class="row g-3">
                    @foreach (['desktop_image_id' => 'cms-picker-preview--desktop', 'mobile_image_id' => 'cms-picker-preview--mobile', 'english_image_id' => 'cms-picker-preview--desktop'] as $imageField => $previewClass)
                        @include('backend.components.image-upload', [
                            'field' => $imageField, 'label' => __('hero.fields.'.$imageField), 'value' => $slide->$imageField, 'previewClass' => $previewClass,
                        ])
                    @endforeach
                </div>
            </section>

            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('hero.content') }}</h2>
                <p class="text-muted">{{ __('hero.editor_hint') }}</p>
                <div class="row g-3 mb-3">
                    @foreach (\App\Models\HeroSlide::VISIBILITY_FIELDS as $field)
                        @include('backend.slides.select', [
                            'field' => $field, 'value' => (int) $slide->$field,
                            'options' => [1 => __('hero.visible'), 0 => __('hero.hidden')],
                        ])
                    @endforeach
                </div>
                @include('backend.components.localized-content-fields', [
                    'prefix' => 'slide-content',
                    'record' => $slide,
                    'fields' => \Illuminate\Support\Arr::only(\App\Models\HeroSlide::FIELDS, ['headline', 'subtitle', 'description', 'primary_label', 'secondary_label']),
                    'catalog' => 'hero.fields',
                    'richTextFields' => ['description'],
                ])
            </section>
            @foreach (['primary', 'secondary'] as $cta)
                <section class="card-custom-p mb-4">
                    <h2 class="section-title">{{ __('hero.'.$cta) }}</h2>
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
                </section>
            @endforeach
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
    @if ($slide->exists)
        @include('backend.menus.delete', ['action' => route('backend.slides.destroy', $slide), 'deleteId' => 'delete-record'])
    @endif
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/backend/vendor/tinymce/tinymce.min.js') }}" defer></script>
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
