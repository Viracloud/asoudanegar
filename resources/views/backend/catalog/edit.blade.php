@extends('backend.layouts.app')
@section('title', __('catalog.'.$resource))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('catalog.'.$resource) }}</h1>
        <div class="d-flex flex-wrap gap-2">
            <a class="btn btn-outline-primary" href="{{ route('backend.'.$resource.'.index') }}">{{ __('catalog.back') }}</a>
            @if ($productMode && $record->exists)
                <a class="btn btn-outline-primary" href="{{ route('backend.products.show', $record) }}">{{ __('about.preview') }}</a>
            @endif
        </div>
    </div>
    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ $record->exists ? route('backend.'.$resource.'.update', $record) : route('backend.'.$resource.'.store') }}">
        @csrf
        @if ($record->exists)
            @method('PUT')
        @endif
        @include('backend.components.form-heading', ['title' => __('cms.form.'.($record->exists ? 'edit' : 'create'), ['item' => __('catalog.'.$resource)])])
        <div class="card-body">
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                @if ($productMode)
                    <p>{{ __('catalog.publish_hint') }}</p>
                @endif
                <div class="row g-3">
                @include('backend.components.cms-field', ['field' => 'display_order', 'label' => __('services.display_order'), 'value' => $record->display_order, 'type' => 'number', 'maximum' => 4294967295])
                @php($flags = ['is_published' => [__('hero.draft'), __('hero.published')]])
                @if ($productMode)
                    @php($flags += ['show_on_homepage' => [__('about.hidden'), __('about.visible')], 'is_featured' => [__('catalog.no'), __('catalog.yes')]])
                @endif
                @foreach ($flags as $field => $options)
                    <div class="col-12 col-md-6">
                        <label for="{{ $field }}" class="label-custom">{{ __('catalog.'.$field) }}</label>
                        <select class="form-control-custom" name="{{ $field }}" id="{{ $field }}">
                            @foreach ($options as $value => $label)
                                <option value="{{ $value }}" @selected((string) $value === old($field, (string) (int) $record->$field))>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error($field)<p class="text-danger">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                @include('backend.components.image-upload', ['field' => 'image_id', 'label' => __('catalog.image'), 'value' => $record->image_id])
                @if ($productMode)
                    <div class="col-12 col-md-6">
                        <label for="category_id" class="label-custom">{{ __('catalog.category') }}</label>
                        <select class="form-control-custom" id="category_id" name="category_id">
                            <option value="">{{ __('catalog.no_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $category->id === (string) old('category_id', $record->category_id))>
                                    {{ $category->localized('name') }}@if (!$category->is_published) ({{ __('hero.draft') }})@endif
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="text-danger">{{ $message }}</p>@enderror
                    </div>
                    @include('backend.components.image-upload', [
                        'field' => 'gallery', 'label' => __('catalog.gallery'), 'value' => $record->gallery->modelKeys(),
                    ])
                @endif
                </div>
            </section>
            @include('backend.components.localized-content-fields', ['prefix' => 'catalog', 'catalog' => 'catalog', 'record' => $record, 'fields' => $record::FIELDS])
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
    @if ($record->exists)
        <form id="delete-record" class="card-custom-p mt-4 space-y-3" method="POST" action="{{ route('backend.'.$resource.'.destroy', $record) }}">
            @csrf
            @method('DELETE')
            <h2 class="section-title">{{ __('catalog.delete') }}</h2>
            <p>{{ __('catalog.delete_hint') }}</p>
            @error('category')<p class="text-danger">{{ $message }}</p>@enderror
            <button class="btn-outline-danger-sm">{{ __('catalog.delete') }}</button>
        </form>
    @endif
@endsection

@include('backend.components.cms-assets')
