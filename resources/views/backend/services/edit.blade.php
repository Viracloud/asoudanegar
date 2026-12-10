@extends('backend.layouts.app')
@section('title', __('services.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 justify-content-between mb-4">
        <h1 class="h3">{{ __('services.title') }}</h1>
        <div>
            <a class="btn btn-outline-primary" href="{{ route('backend.services.index') }}">{{ __('services.back') }}</a>
            @if ($service->exists)
                <a class="btn btn-outline-primary" href="{{ route('backend.services.show', $service) }}">{{ __('about.preview') }}</a>
            @endif
        </div>
    </div>
    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ $service->exists ? route('backend.services.update', $service) : route('backend.services.store') }}">
        @csrf
        @if ($service->exists)
            @method('PUT')
        @endif
        @include('backend.components.form-heading', ['title' => __('cms.form.'.($service->exists ? 'edit' : 'create'), ['item' => __('services.title')])])
        <div class="card-body">
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <p>{{ __('services.publish_hint') }}</p>
                <div class="row g-3">
                @include('backend.components.cms-field', ['field' => 'display_order', 'label' => __('services.display_order'), 'value' => $service->display_order, 'type' => 'number', 'maximum' => 4294967295])
                @foreach ([
                    'is_published' => [__('hero.draft'), __('hero.published')],
                    'show_on_homepage' => [__('about.hidden'), __('about.visible')],
                ] as $field => $options)
                    @php($selected = old($field, (int) $service->$field))
                    <div class="col-12 col-md-6">
                        <label for="{{ $field }}" class="label-custom">{{ __('services.'.$field) }}</label>
                        <select class="form-control-custom @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}">
                            @foreach ($options as $value => $label)
                                <option value="{{ $value }}" @selected(is_scalar($selected) && (string) $selected === (string) $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                @include('backend.components.image-upload', ['field' => 'image_id', 'label' => __('services.image'), 'value' => $service->image_id])
                </div>
            </section>
            @include('backend.components.localized-content-fields', ['prefix' => 'service', 'catalog' => 'services', 'titleKey' => 'service_title', 'record' => $service, 'fields' => \App\Models\Service::FIELDS])
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@include('backend.components.cms-assets')
