@extends('backend.layouts.app')
@section('title', __('business-areas.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('business-areas.title') }}</h1>
        <div>
            <a class="btn btn-outline-primary" href="{{ route('backend.business-areas.index') }}">{{ __('business-areas.back') }}</a>
            @if ($area->exists)
                <a class="btn btn-outline-primary" href="{{ route('backend.business-areas.show', $area) }}">{{ __('about.preview') }}</a>
            @endif
        </div>
    </div>
    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ $area->exists ? route('backend.business-areas.update', $area) : route('backend.business-areas.store') }}">
        @csrf
        @if ($area->exists)
            @method('PUT')
        @endif
        @include('backend.components.form-heading', ['title' => __('cms.form.'.($area->exists ? 'edit' : 'create'), ['item' => __('business-areas.title')])])
        <div class="card-body">
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <p>{{ __('business-areas.publish_hint') }}</p>
                <div class="row g-3">
                @include('backend.components.cms-field', ['field' => 'display_order', 'label' => __('business-areas.display_order'), 'value' => $area->display_order, 'type' => 'number', 'maximum' => 4294967295])
                @foreach ([
                    'is_published' => [__('hero.draft'), __('hero.published')],
                    'show_on_homepage' => [__('about.hidden'), __('about.visible')],
                ] as $field => $options)
                    @php($selected = old($field, (int) $area->$field))
                    <div class="col-12 col-md-6">
                        <label for="{{ $field }}" class="label-custom">{{ __('business-areas.'.$field) }}</label>
                        <select class="form-control-custom @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}">
                            @foreach ($options as $value => $label)
                                <option value="{{ $value }}" @selected(is_scalar($selected) && (string) $selected === (string) $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                @foreach (\App\Models\BusinessArea::IMAGES as $field)
                    @include('backend.components.image-upload', ['field' => $field, 'label' => __('about.fields.'.$field), 'value' => $area->$field])
                @endforeach
                </div>
            </section>
            @include('backend.business-areas.localized-fields', ['record' => $area, 'fields' => \App\Models\BusinessArea::FIELDS])
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
