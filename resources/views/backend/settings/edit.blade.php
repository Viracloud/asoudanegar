@extends('backend.layouts.app')
@section('title', __('cms.settings'))
@section('content')
    <h1 class="h3 mb-4">{{ __('cms.settings') }}</h1>
    <form enctype="multipart/form-data" method="POST" action="{{ route('backend.settings.update') }}" class="card admin-form" data-settings-tabs>
        @csrf
        @method('PUT')
        @include('backend.components.form-heading', ['title' => __('cms.form.edit', ['item' => __('cms.settings')])])
        <div class="card-header">
            <div data-tab-list aria-label="{{ __('cms.settings') }}" hidden>
                @foreach (['company', 'branding', 'contact', 'social', 'footer', 'seo', 'pages'] as $tab)
                    <button type="button" class="cms-tab" id="tab-{{ $tab }}" aria-controls="panel-{{ $tab }}">
                        {{ $tab === 'footer' ? __('footer.title') : __('cms.tabs.'.$tab) }}
                    </button>
                @endforeach
            </div>
        </div>
        <div class="card-body">
            <section id="panel-company" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.tabs.company') }}</h2>
                <p class="text-muted">{{ __('cms.translation_hint') }}</p>
                @include('backend.components.localized-fields', [
                    'record' => $settings,
                    'fields' => \Illuminate\Support\Arr::only(\App\Models\Setting::LOCALIZED_FIELDS, ['company_name', 'slogan', 'description', 'address']),
                    'textareaRows' => ['description' => 8],
                ])
            </section>
            <section id="panel-branding" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.tabs.branding') }}</h2>
                <h3 class="section-title">{{ __('cms.main_details') }}</h3>
                <div class="row g-3 mb-3">
                    @foreach (\App\Models\Setting::BRAND_MEDIA_FIELDS as $field)
                        @if (! in_array($field, \App\Models\Setting::PAGE_COVER_MEDIA_FIELDS, true))
                            @include('backend.components.image-upload', ['field' => $field, 'value' => $settings->$field])
                        @endif
                    @endforeach
                    <div class="col-12 col-md-6">
                        <label class="label-custom" for="brand_preset">{{ __('cms.attributes.brand_preset') }}</label>
                        <select class="form-control-custom @error('brand_preset') is-invalid @enderror" name="brand_preset" id="brand_preset">
                            @foreach (\App\Models\Setting::BRAND_PRESETS as $preset)
                                <option value="{{ $preset }}" @selected(old('brand_preset', $settings->brand_preset) === $preset)>
                                    {{ __('cms.presets.'.$preset) }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_preset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <h3 class="section-title">{{ __('cms.page_covers') }}</h3>
                <div class="row g-3 mb-3">
                    @foreach (\App\Models\Setting::PAGE_COVER_MEDIA_FIELDS as $field)
                        @include('backend.components.image-upload', [
                            'field' => $field,
                            'value' => $settings->$field,
                            'focalPointEditable' => true,
                        ])
                    @endforeach
                </div>
                <div class="mb-3">
                    <label class="label-custom" for="brochure_upload">{{ __('cms.brochure') }}</label>
                    <input class="form-control-custom @error('brochure_upload') is-invalid @enderror" type="file" id="brochure_upload" name="brochure_upload" accept="application/pdf,.pdf" aria-describedby="brochure-upload-help">
                    <div class="form-text" id="brochure-upload-help">{{ __('cms.brochure_upload') }}</div>
                    @error('brochure_upload')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    @if ($settings->brochure_path)
                        <p class="mt-2 mb-2">{{ __('cms.brochure_current') }}: <a href="{{ route('frontend.brochure.download', ['locale' => config('locales.default')]) }}">{{ basename($settings->brochure_path) }}</a></p>
                        <div class="form-check">
                            <input type="hidden" name="remove_brochure" value="0">
                            <input class="form-check-input" type="checkbox" name="remove_brochure" id="remove_brochure" value="1" @checked(old('remove_brochure'))>
                            <label class="form-check-label" for="remove_brochure">{{ __('cms.brochure_remove') }}</label>
                        </div>
                    @endif
                    @error('remove_brochure')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <p class="mb-0"><a href="{{ route('backend.media.index') }}">{{ __('backend.gallery') }}</a></p>
            </section>
            <section id="panel-contact" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.tabs.contact') }}</h2>
                <h3 class="section-title">{{ __('contact.fields.contact_heading') }}</h3>
                @include('backend.components.localized-fields', [
                    'record' => $settings,
                    'fields' => \App\Models\Setting::CONTACT_FIELDS,
                    'fieldLabels' => __('contact.fields'),
                ])
                <div class="form-check mb-3">
                    <input type="hidden" name="contact_intro_visible" value="0">
                    <input type="checkbox" class="form-check-input" id="contact_intro_visible" name="contact_intro_visible" value="1"
                        @checked(old('contact_intro_visible', $settings->contact_intro_visible))>
                    <label class="form-check-label" for="contact_intro_visible">{{ __('contact.fields.contact_intro_visible') }}</label>
                    @error('contact_intro_visible')<div class="text-danger">{{ $message }}</div>@enderror
                </div>

                <h3 class="section-title">{{ __('cms.main_details') }}</h3>
                <div class="row g-3 mb-3">
                    @foreach (\App\Models\Setting::PHONE_FIELDS as $field)
                        @include('backend.components.cms-field', ['field' => $field, 'value' => $settings->$field, 'type' => 'tel', 'limit' => 32])
                    @endforeach
                    @include('backend.components.cms-field', ['field' => 'email', 'value' => $settings->email, 'type' => 'email', 'limit' => 254])
                    @foreach (['website_url', 'map_url'] as $field)
                        @include('backend.components.cms-field', ['field' => $field, 'value' => $settings->$field, 'type' => 'url', 'limit' => 2048])
                    @endforeach
                </div>
                <div class="form-check mb-3">
                    <input type="hidden" name="whatsapp_floating_visible" value="0">
                    <input type="checkbox" class="form-check-input" id="whatsapp_floating_visible" name="whatsapp_floating_visible" value="1"
                        @checked(old('whatsapp_floating_visible', $settings->whatsapp_floating_visible))>
                    <label class="form-check-label" for="whatsapp_floating_visible">{{ __('contact.whatsapp_floating_visible') }}</label>
                    @error('whatsapp_floating_visible')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
                <h3 class="section-title">{{ __('contact.inquiry_notifications') }}</h3>
                @foreach (['contact_map_verified', 'inquiry_notifications'] as $option)
                    <div class="form-check mb-3">
                        <input type="hidden" name="{{ $option }}" value="0">
                        <input type="checkbox" class="form-check-input" name="{{ $option }}" id="{{ $option }}" value="1"
                            @if ($option === 'contact_map_verified') aria-describedby="contact-map-hint" @endif
                            @checked(old($option, $settings->$option))>
                        <label class="form-check-label" for="{{ $option }}">{{ __('contact.'.$option) }}</label>
                        @if ($option === 'contact_map_verified')
                            <div class="form-text" id="contact-map-hint">{{ __('contact.map_hint') }}</div>
                        @endif
                        @error($option)<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </section>
            <section id="panel-social" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.tabs.social') }}</h2>
                <h3 class="section-title">{{ __('cms.main_details') }}</h3>
                <div class="row g-3 mb-3">
                    @foreach (['facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url'] as $field)
                        @include('backend.components.cms-field', ['field' => $field, 'value' => $settings->$field, 'type' => 'url', 'limit' => 2048])
                    @endforeach
                </div>
            </section>
            <section id="panel-footer" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('footer.title') }}</h2>
                <p class="text-muted">{{ __('footer.settings_hint') }}</p>
                <p><a href="{{ route('backend.email-form.edit') }}">{{ __('footer.email_form') }}</a></p>
                <h3 class="section-title">{{ __('footer.manage_links') }}</h3>
                <p><a href="{{ route('backend.menus.index') }}">{{ __('footer.manage_links') }}</a></p>
                <h3 class="section-title">{{ __('cms.main_details') }}</h3>
                @include('backend.components.localized-fields', [
                    'record' => $settings, 'fields' => \App\Models\Setting::FOOTER_FIELDS, 'fieldLabels' => __('footer.fields'),
                ])
                <h3 class="section-title">{{ __('footer.title') }}</h3>
                @foreach (\App\Models\Setting::FOOTER_VISIBILITY as $option)
                    <div class="form-check mb-3">
                        <input type="hidden" name="{{ $option }}" value="0">
                        <input type="checkbox" class="form-check-input" name="{{ $option }}" id="{{ $option }}" value="1" @checked(old($option, $settings->$option))>
                        <label class="form-check-label" for="{{ $option }}">{{ __('footer.fields.'.$option) }}</label>
                        @error($option)<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </section>
            <section id="panel-seo" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.tabs.seo') }}</h2>
                <p class="text-muted">{{ __('cms.translation_hint') }}</p>
                <h3 class="section-title">{{ __('cms.main_details') }}</h3>
                @include('backend.components.localized-fields', [
                    'record' => $settings, 'fields' => \Illuminate\Support\Arr::only(\App\Models\Setting::LOCALIZED_FIELDS, ['seo_title', 'seo_description']),
                ])
            </section>
            <section id="panel-pages" class="card-custom-p mb-4">
                <h2 class="section-title">{{ __('cms.tabs.pages') }}</h2>
                <p class="text-muted">{{ __('cms.page_cover_text_hint') }}</p>
                <h3 class="section-title">{{ __('catalog.products') }}</h3>
                @include('backend.components.localized-fields', [
                    'record' => $settings,
                    'fields' => \App\Models\Setting::PRODUCT_PAGE_FIELDS,
                    'fieldLabels' => __('cms.attributes'),
                ])
                <div class="form-check mb-3">
                    <input type="hidden" name="products_intro_visible" value="0">
                    <input type="checkbox" class="form-check-input" id="products_intro_visible" name="products_intro_visible" value="1"
                        @checked(old('products_intro_visible', $settings->products_intro_visible))>
                    <label class="form-check-label" for="products_intro_visible">{{ __('cms.attributes.products_intro_visible') }}</label>
                    @error('products_intro_visible')<div class="text-danger">{{ $message }}</div>@enderror
                </div>
            </section>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn-admin-primary">{{ __('cms.save') }}</button>
        </div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
