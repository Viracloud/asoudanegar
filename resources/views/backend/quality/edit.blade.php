@extends('backend.layouts.app')
@section('title', $item->exists ? __('quality.edit') : __('quality.create'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ $item->exists ? __('quality.edit') : __('quality.create') }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('backend.quality.index') }}">{{ __('quality.title') }}</a>
            @if ($item->exists)
                <a class="btn btn-outline-primary" href="{{ route('backend.quality.show', $item) }}">{{ __('about.preview') }}</a>
            @endif
        </div>
    </div>
    <form enctype="multipart/form-data" class="card admin-form" data-quality-item-form
        method="POST" action="{{ $item->exists ? route('backend.quality.update', $item) : route('backend.quality.store') }}">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        <div class="card-body">
            <section class="card-custom-p">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                @include('backend.quality.toggle', [
                    'field' => 'is_certificate', 'value' => $item->is_certificate,
                    'options' => [__('quality.commitment'), __('quality.certificate')], 'controls' => 'quality-certificate',
                ])
            </section>

            <section class="card-custom-p quality-editor__translations">
                <h2 class="section-title">{{ __('quality.item_text') }}</h2>
                @include('backend.components.localized-content-fields', [
                    'prefix' => 'quality-item', 'catalog' => 'quality',
                    'titleKey' => 'item_title', 'record' => $item, 'fields' => \App\Models\QualityCommitment::FIELDS,
                ])
            </section>

            <section class="card-custom-p">
                <h2 class="section-title">{{ __('quality.optional_image') }}</h2>
                @include('backend.components.image-upload', ['field' => 'image_id', 'label' => __('cms.upload'), 'value' => $item->image_id])
            </section>

            <fieldset id="quality-certificate" class="card-custom-p" aria-labelledby="quality-certificate-heading" data-quality-certificate>
                <div class="d-grid gap-3">
                    <div>
                        <h2 id="quality-certificate-heading" class="section-title">{{ __('quality.certificate') }}</h2>
                        <p id="quality-certificate-help" class="text-muted mb-0">{{ __('quality.certificate_hint') }}</p>
                    </div>
                    @include('backend.components.cms-field', [
                        'field' => 'certificate_evidence', 'label' => __('quality.certificate_evidence'),
                        'value' => $item->certificate_evidence, 'type' => 'textarea', 'limit' => 2000, 'column' => 'col-12',
                    ])
                    @include('backend.quality.toggle', [
                        'field' => 'certificate_approved', 'value' => $item->certificate_approved,
                        'options' => [__('quality.pending'), __('quality.approved')], 'helpId' => 'quality-certificate-help',
                    ])
                </div>
            </fieldset>

            <section class="card-custom-p">
                <h2 class="section-title">{{ __('quality.publication') }}</h2>
                <p id="quality-publication-help" class="text-muted">{{ __('quality.publish_hint') }}</p>
                <div class="row g-3">
                    @include('backend.quality.toggle', [
                        'field' => 'is_published', 'label' => 'services.is_published', 'value' => $item->is_published,
                        'options' => [__('hero.draft'), __('hero.published')], 'helpId' => 'quality-publication-help',
                    ])
                    @include('backend.components.cms-field', [
                        'field' => 'display_order', 'label' => __('services.display_order'),
                        'value' => $item->display_order, 'type' => 'number', 'maximum' => 4294967295,
                    ])
                </div>
            </section>
        </div>
        <div class="card-footer"><button type="submit" class="btn-admin-primary">{{ __('quality.save_item') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
