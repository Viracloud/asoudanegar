@extends('backend.layouts.app')
@section('title', __('quality.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('quality.title') }}</h1>
        <div>
            <a class="btn btn-outline-primary" href="{{ route('backend.quality.index') }}">{{ __('services.back') }}</a>
            @if ($item->exists)
                <a class="btn btn-outline-primary" href="{{ route('backend.quality.show', $item) }}">{{ __('about.preview') }}</a>
            @endif
        </div>
    </div>
    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ $item->exists ? route('backend.quality.update', $item) : route('backend.quality.store') }}">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        @include('backend.components.form-heading', ['title' => __('cms.form.'.($item->exists ? 'edit' : 'create'), ['item' => __('quality.title')])])
        <div class="card-body">
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <p>{{ __('quality.publish_hint') }}</p>
                <div class="row g-3">
                @include('backend.components.cms-field', ['field' => 'display_order', 'label' => __('services.display_order'),
                    'value' => $item->display_order, 'type' => 'number', 'maximum' => 4294967295])
                @include('backend.quality.toggle', ['field' => 'is_published', 'label' => 'services.is_published',
                    'value' => $item->is_published, 'options' => [__('hero.draft'), __('hero.published')]])
                @include('backend.components.image-upload', ['field' => 'image_id', 'label' => __('services.image'), 'value' => $item->image_id])
                </div>
            </section>
            @include('backend.components.localized-content-fields', ['prefix' => 'quality-item', 'catalog' => 'quality',
                'titleKey' => 'item_title', 'record' => $item, 'fields' => \App\Models\QualityCommitment::FIELDS])

            <fieldset class="card-custom-p mt-4">
                <legend class="section-title">{{ __('quality.certificate') }}</legend>
                <p>{{ __('quality.certificate_hint') }}</p>
                <div class="row">
                    @include('backend.quality.toggle', ['field' => 'is_certificate', 'value' => $item->is_certificate,
                        'options' => [__('quality.commitment'), __('quality.certificate')]])
                    @include('backend.quality.toggle', ['field' => 'certificate_approved', 'value' => $item->certificate_approved,
                        'options' => [__('quality.pending'), __('quality.approved')]])
                    @include('backend.components.cms-field', ['field' => 'certificate_evidence', 'label' => __('quality.certificate_evidence'),
                        'value' => $item->certificate_evidence, 'type' => 'textarea', 'limit' => 2000, 'column' => 'col-12'])
                </div>
            </fieldset>
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
