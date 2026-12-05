@extends('backend.layouts.app')
@section('title', __('cms.settings'))
@section('content')
    <h1 class="h3 mb-4">{{ __('cms.settings') }}</h1>
    <form method="POST" action="{{ route('backend.settings.update') }}" class="card" data-settings-tabs>
        @csrf
        @method('PUT')
        <div class="card-header">
            <div data-tab-list aria-label="{{ __('cms.settings') }}" hidden>
                @foreach (['company', 'branding', 'contact', 'social', 'footer', 'seo'] as $tab)
                    <button type="button" class="cms-tab" id="tab-{{ $tab }}" aria-controls="panel-{{ $tab }}">
                        {{ $tab === 'footer' ? __('footer.title') : __('cms.tabs.'.$tab) }}
                    </button>
                @endforeach
            </div>
        </div>
        <div class="card-body">
            <section id="panel-company">
                <h2 class="h5 mb-3">{{ __('cms.tabs.company') }}</h2>
                <p class="text-muted">{{ __('cms.translation_hint') }}</p>
                @include('backend.components.localized-fields', [
                    'record' => $settings, 'fields' => \Illuminate\Support\Arr::only(\App\Models\Setting::LOCALIZED_FIELDS, ['company_name', 'slogan', 'description', 'address']),
                ])
            </section>
            <section id="panel-branding">
                <h2 class="h5 mb-3">{{ __('cms.tabs.branding') }}</h2>
                <div class="row g-3 mb-3">
                    @foreach (['logo_id', ...\App\Models\Setting::LOCALIZED_LOGO_FIELDS] as $field)
                        @include('backend.components.media-picker', ['field' => $field, 'value' => $settings->$field])
                    @endforeach
                    @include('backend.components.media-picker', ['field' => 'favicon_id', 'value' => $settings->favicon_id])
                    <div class="col-12 col-md-6">
                        <label class="form-label" for="brand_preset">{{ __('cms.attributes.brand_preset') }}</label>
                        <select class="form-select @error('brand_preset') is-invalid @enderror" name="brand_preset" id="brand_preset">
                            @foreach (\App\Models\Setting::BRAND_PRESETS as $preset)
                                <option value="{{ $preset }}" @selected(old('brand_preset', $settings->brand_preset) === $preset)>
                                    {{ __('cms.presets.'.$preset) }}
                                </option>
                            @endforeach
                        </select>
                        @error('brand_preset')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                </div>
                <a href="{{ route('backend.media.index') }}">{{ __('cms.media') }}</a>
            </section>
            <section id="panel-contact">
                <h2 class="h5 mb-3">{{ __('cms.tabs.contact') }}</h2>
                @include('backend.components.localized-fields', [
                    'record' => $settings,
                    'fields' => \App\Models\Setting::CONTACT_FIELDS,
                    'fieldLabels' => __('contact.fields'),
                ])
                <div class="row g-3 mb-3">
                    @foreach (\App\Models\Setting::PHONE_FIELDS as $field)
                        @include('backend.components.cms-field', ['field' => $field, 'value' => $settings->$field, 'type' => 'tel', 'limit' => 32])
                    @endforeach
                    @include('backend.components.cms-field', ['field' => 'email', 'value' => $settings->email, 'type' => 'email', 'limit' => 254])
                    @foreach (['website_url', 'map_url'] as $field)
                        @include('backend.components.cms-field', ['field' => $field, 'value' => $settings->$field, 'type' => 'url', 'limit' => 2048])
                    @endforeach
                </div>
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
            <section id="panel-social">
                <h2 class="h5 mb-3">{{ __('cms.tabs.social') }}</h2>
                <div class="row g-3 mb-3">
                    @foreach (['facebook_url', 'instagram_url', 'linkedin_url', 'youtube_url'] as $field)
                        @include('backend.components.cms-field', ['field' => $field, 'value' => $settings->$field, 'type' => 'url', 'limit' => 2048])
                    @endforeach
                </div>
            </section>
            <section id="panel-footer">
                <h2 class="h5 mb-3">{{ __('footer.title') }}</h2>
                <p class="text-muted">{{ __('footer.settings_hint') }}</p>
                <p><a href="{{ route('backend.menus.index') }}">{{ __('footer.manage_links') }}</a></p>
                @include('backend.components.localized-fields', [
                    'record' => $settings, 'fields' => \App\Models\Setting::FOOTER_FIELDS, 'fieldLabels' => __('footer.fields'),
                ])
                @foreach (\App\Models\Setting::FOOTER_VISIBILITY as $option)
                    <div class="form-check mb-3">
                        <input type="hidden" name="{{ $option }}" value="0">
                        <input type="checkbox" class="form-check-input" name="{{ $option }}" id="{{ $option }}" value="1" @checked(old($option, $settings->$option))>
                        <label class="form-check-label" for="{{ $option }}">{{ __('footer.fields.'.$option) }}</label>
                        @error($option)<div class="text-danger">{{ $message }}</div>@enderror
                    </div>
                @endforeach
            </section>
            <section id="panel-seo">
                <h2 class="h5 mb-3">{{ __('cms.tabs.seo') }}</h2>
                <p class="text-muted">{{ __('cms.translation_hint') }}</p>
                @include('backend.components.localized-fields', [
                    'record' => $settings, 'fields' => \Illuminate\Support\Arr::only(\App\Models\Setting::LOCALIZED_FIELDS, ['seo_title', 'seo_description']),
                ])
            </section>
        </div>
        <div class="card-footer">
            <button type="submit" class="btn btn-primary">{{ __('cms.save') }}</button>
        </div>
    </form>
@endsection

@push('styles')
    <link rel="stylesheet" href="{{ asset('assets/backend/css/cms.css') }}">
@endpush
@push('scripts')
    <script src="{{ asset('assets/backend/js/cms.js') }}" defer></script>
@endpush
