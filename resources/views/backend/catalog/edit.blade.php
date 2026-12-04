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
    <form class="card" method="POST" action="{{ $record->exists ? route('backend.'.$resource.'.update', $record) : route('backend.'.$resource.'.store') }}">
        @csrf
        @if ($record->exists)
            @method('PUT')
        @endif
        <div class="card-body">
            @if ($productMode)
                <p>{{ __('catalog.publish_hint') }}</p>
            @endif
            <div class="row g-3 mb-4">
                @include('backend.components.cms-field', ['field' => 'display_order', 'label' => __('services.display_order'), 'value' => $record->display_order, 'type' => 'number', 'maximum' => 4294967295])
                @php($flags = ['is_published' => [__('hero.draft'), __('hero.published')]])
                @if ($productMode)
                    @php($flags += ['show_on_homepage' => [__('about.hidden'), __('about.visible')], 'is_featured' => [__('catalog.no'), __('catalog.yes')]])
                @endif
                @foreach ($flags as $field => $options)
                    <div class="col-12 col-md-6">
                        <label for="{{ $field }}" class="form-label">{{ __('catalog.'.$field) }}</label>
                        <select class="form-select" name="{{ $field }}" id="{{ $field }}">
                            @foreach ($options as $value => $label)
                                <option value="{{ $value }}" @selected((string) $value === old($field, (string) (int) $record->$field))>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error($field)<p class="text-danger">{{ $message }}</p>@enderror
                    </div>
                @endforeach
                @include('backend.components.media-picker', ['field' => 'image_id', 'label' => __('catalog.image'), 'value' => $record->image_id])
                @if ($productMode)
                    <div class="col-12 col-md-6">
                        <label for="category_id" class="form-label">{{ __('catalog.category') }}</label>
                        <select class="form-select" id="category_id" name="category_id">
                            <option value="">{{ __('catalog.no_category') }}</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected((string) $category->id === (string) old('category_id', $record->category_id))>
                                    {{ $category->localized('name') }}@if (!$category->is_published) ({{ __('hero.draft') }})@endif
                                </option>
                            @endforeach
                        </select>
                        @error('category_id')<p class="text-danger">{{ $message }}</p>@enderror
                    </div>
                    @php($selectedImages = collect((array) old('gallery', $record->gallery->modelKeys())))
                    <fieldset class="col-12">
                        <legend class="form-label">{{ __('catalog.gallery') }}</legend>
                        <p id="gallery-help" class="form-text">{{ __('catalog.gallery_hint') }}</p>
                        <div class="row row-cols-1 row-cols-md-2 gy-2" aria-describedby="gallery-help">
                            @foreach ($images as $image)
                                <div><div class="form-check text-break">
                                    <input class="form-check-input" type="checkbox" id="gallery-{{ $image->id }}" name="gallery[]" value="{{ $image->id }}" @checked($selectedImages->contains($image->id))>
                                    <label class="form-check-label" for="gallery-{{ $image->id }}">{{ $image->original_name }} (#{{ $image->id }})</label>
                                </div></div>
                            @endforeach
                        </div>
                        @foreach ($errors->get('gallery*') as $messages)
                            @foreach ($messages as $message)<p class="text-danger">{{ $message }}</p>@endforeach
                        @endforeach
                    </fieldset>
                @endif
            </div>
            @include('backend.components.localized-content-fields', ['prefix' => 'catalog', 'catalog' => 'catalog', 'record' => $record, 'fields' => $record::FIELDS])
        </div>
        <div class="card-footer"><button class="btn btn-primary">{{ __('cms.save') }}</button></div>
    </form>
    @if ($record->exists)
        <form class="card mt-4" method="POST" action="{{ route('backend.'.$resource.'.destroy', $record) }}">
            @csrf
            @method('DELETE')
            <div class="card-body">
                <h2 class="h6">{{ __('catalog.delete') }}</h2>
                <p>{{ __('catalog.delete_hint') }}</p>
                @error('category')<p class="text-danger">{{ $message }}</p>@enderror
                <button class="btn btn-outline-danger">{{ __('catalog.delete') }}</button>
            </div>
        </form>
    @endif
@endsection

@include('backend.components.cms-assets')
