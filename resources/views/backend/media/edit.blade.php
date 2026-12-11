@extends('backend.layouts.app')
@section('title', __('cms.edit_image'))
@section('content')
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-4">
        <h1 class="h3 mb-0">{{ __('cms.edit_image') }}</h1>
        <a href="{{ route('backend.media.index') }}">{{ __('backend.gallery') }}</a>
    </div>
    <div class="row g-3">
        <div class="col-12 col-xl-4">
            <div class="card">
                <img class="card-img-top cms-thumbnail" src="{{ route('backend.media.preview', $media) }}" alt="{{ $media->alt() ?? '' }}">
                <div class="card-body">
                    <h2 class="h6 text-break"><bdi>{{ $media->original_name }}</bdi></h2>
                    @include('backend.media.details')
                    @include('backend.media.delete', ['deleteLabel' => __('cms.delete'), 'deleteId' => 'delete-media'])
                </div>
            </div>
        </div>
        <div class="col-12 col-xl-8">
            <form method="POST" action="{{ route('backend.media.update', $media) }}" class="card admin-form">
                @csrf
                @method('PUT')
                @include('backend.components.form-heading', ['title' => __('cms.form.edit', ['item' => __('cms.attributes.image')])])
                <div class="card-body">
                    @include('backend.components.localized-fields', ['record' => $media, 'fields' => ['alt' => 255]])
                    <section class="card-custom-p mb-4">
                        <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                        <div class="row g-3">
                            @foreach (['source', 'license'] as $field)
                                @include('backend.components.cms-field', ['field' => $field, 'value' => $media->$field, 'limit' => 255])
                            @endforeach
                            @foreach (['focal_x', 'focal_y'] as $field)
                                @include('backend.components.cms-field', ['field' => $field, 'value' => $media->$field, 'type' => 'number'])
                            @endforeach
                        </div>
                    </section>
                </div>
                <div class="card-footer">
                    <button type="submit" class="btn-admin-primary">{{ __('cms.save') }}</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@include('backend.components.cms-assets')
