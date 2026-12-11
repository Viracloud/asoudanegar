@extends('backend.layouts.app')
@section('title', __('about.title'))

@section('content')
    <div class="d-flex flex-wrap gap-3 align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0">{{ __('about.title') }}</h1>
        <a class="btn btn-outline-primary" href="{{ route('backend.about.preview') }}">{{ __('about.preview') }}</a>
    </div>

    <form enctype="multipart/form-data" class="card admin-form" method="POST" action="{{ route('backend.about.update') }}">
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('cms.form.edit', ['item' => __('about.title')])])
        <div class="card-body">
            @php
                $destinations = ['' => __('hero.no_destination'), 'frontend.about' => __('about.title'), 'frontend.contact' => __('contact.title')];
                $aboutFieldGroups = [
                    __('cms.main_details') => ['eyebrow', 'heading'],
                    __('about.tab_content') => ['about_tab_label', 'introduction', 'vision_tab_label', 'vision', 'contact_tab_label', 'contact_tab_description'],
                    __('about.statistic_checklist') => ['statistic_label', 'checklist_item_one', 'checklist_item_two', 'checklist_item_three'],
                    __('about.primary_cta') => ['cta_label'],
                    __('about.image_overlay') => ['overlay_heading', 'overlay_link_label'],
                    __('about.full_profile') => ['description', 'mission', 'values'],
                ];
            @endphp
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <p>{{ __('about.publish_hint') }}</p>
                <div class="row g-3">
                @foreach ([
                    'is_published' => [0 => __('hero.draft'), 1 => __('hero.published')],
                    'is_visible' => [0 => __('about.hidden'), 1 => __('about.visible')],
                    'statistic_visible' => [0 => __('about.hidden'), 1 => __('about.visible')],
                    'cta_destination' => $destinations,
                    'overlay_destination' => $destinations,
                ] as $field => $options)
                    @php($selected = old($field, is_bool($about->$field) ? (int) $about->$field : $about->$field))
                    <div class="col-12 col-md-6">
                        <label for="{{ $field }}" class="label-custom">{{ __('about.fields.'.$field) }}</label>
                        <select id="{{ $field }}" name="{{ $field }}" @class(['form-control-custom', 'is-invalid' => $errors->has($field)])>
                            @foreach ($options as $value => $label)
                                <option value="{{ $value }}" @selected((is_scalar($selected) || $selected === null) && (string) $selected === (string) $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                        @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                @endforeach
                @include('backend.components.cms-field', [
                    'field' => 'statistic_value', 'label' => __('about.fields.statistic_value'),
                    'value' => $about->statistic_value, 'type' => 'text', 'limit' => 20, 'dir' => 'ltr',
                    'lang' => config('locales.supported')[app()->getLocale()]['lang'],
                ])
                @foreach (\App\Models\AboutCompany::IMAGES as $field)
                    @include('backend.components.image-upload', ['field' => $field, 'label' => __('about.fields.'.$field), 'value' => $about->$field])
                @endforeach
                </div>
            </section>

            @include('backend.components.localized-content-fields', [
                'prefix' => 'about',
                'record' => $about,
                'fields' => \App\Models\AboutCompany::FIELDS,
                'catalog' => 'about.fields',
                'fieldGroups' => $aboutFieldGroups,
            ])
        </div>
        <div class="card-footer"><button class="btn-admin-primary">{{ __('cms.save') }}</button></div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
