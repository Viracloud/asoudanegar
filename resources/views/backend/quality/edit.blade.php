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
    <form class="card" method="POST" action="{{ $item->exists ? route('backend.quality.update', $item) : route('backend.quality.store') }}">
        @csrf
        @if ($item->exists)
            @method('PUT')
        @endif
        <div class="card-body">
            <p>{{ __('quality.publish_hint') }}</p>
            <div class="row g-3 mb-4">
                @include('backend.components.cms-field', ['field' => 'display_order', 'label' => __('services.display_order'),
                    'value' => $item->display_order, 'type' => 'number', 'maximum' => 4294967295])
                @include('backend.quality.toggle', ['field' => 'is_published', 'label' => 'services.is_published',
                    'value' => $item->is_published, 'options' => [__('hero.draft'), __('hero.published')]])
                @include('backend.components.media-picker', ['field' => 'image_id', 'label' => __('services.image'), 'value' => $item->image_id])
            </div>
            @include('backend.components.localized-content-fields', ['prefix' => 'quality-item', 'catalog' => 'quality',
                'titleKey' => 'item_title', 'record' => $item, 'fields' => \App\Models\QualityCommitment::FIELDS])

            <fieldset class="border rounded p-3 mt-4">
                <legend class="float-none w-auto px-2 h6">{{ __('quality.certificate') }}</legend>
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
        <div class="card-footer"><button class="btn btn-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
