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
            <section class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.main_details') }}</h2>
                <p>{{ __('about.publish_hint') }}</p>
                <div class="row g-3">
                @foreach ([
                    'is_published' => [0 => __('hero.draft'), 1 => __('hero.published')],
                    'is_visible' => [0 => __('about.hidden'), 1 => __('about.visible')],
                    'cta_destination' => ['' => __('hero.no_destination'), \App\Models\AboutCompany::PAGE_ROUTE => __('about.title')],
                ] as $field => $options)
                    @php($selected = old($field, $field === 'cta_destination' ? $about->$field : (int) $about->$field))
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
                @foreach (\App\Models\AboutCompany::IMAGES as $field)
                    @include('backend.components.image-upload', ['field' => $field, 'label' => __('about.fields.'.$field), 'value' => $about->$field])
                @endforeach
                </div>
            </section>

            <div data-settings-tabs>
                <div class="mb-3" data-tab-list aria-label="{{ __('about.languages') }}" hidden>
                    @foreach (config('locales.supported') as $code => $language)
                        <button class="cms-tab" type="button" id="about-tab-{{ $code }}" aria-controls="about-panel-{{ $code }}"
                            lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</button>
                    @endforeach
                </div>
                @foreach (config('locales.supported') as $code => $language)
                    <section id="about-panel-{{ $code }}" class="card-custom-p mb-3">
                        <h2 class="section-title" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">{{ $language['label'] }}</h2>
                        <div class="row g-3">
                            @foreach (\App\Models\AboutCompany::FIELDS as $key => $limit)
                                @include('backend.components.cms-field', [
                                    'field' => $key.'_'.$code, 'label' => __('about.fields.'.$key), 'value' => $about->getAttribute($key.'_'.$code),
                                    'type' => $limit > 255 ? 'textarea' : 'text', 'limit' => $limit,
                                    'column' => $limit > 255 ? 'col-12' : 'col-12 col-md-6',
                                    'lang' => $language['lang'], 'dir' => $language['dir'],
                                ])
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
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
