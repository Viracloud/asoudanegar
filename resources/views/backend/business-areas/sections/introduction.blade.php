<section class="card-custom-p mb-4" aria-labelledby="business-areas-introduction-settings">
    <h2 class="section-title" id="business-areas-introduction-settings">{{ __('business-areas.introduction') }}</h2>
    <p>{{ __('business-areas.optional_section_hint') }}</p>
    <div class="form-check mb-3">
        <input type="hidden" name="business_areas_introduction_visible" value="0">
        <input type="checkbox" class="form-check-input" id="business_areas_introduction_visible" name="business_areas_introduction_visible" value="1"
            @checked(old('business_areas_introduction_visible', $settings->business_areas_introduction_visible))>
        <label class="form-check-label" for="business_areas_introduction_visible">{{ __('business-areas.introduction_visible') }}</label>
        @error('business_areas_introduction_visible')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="row g-3 mb-3">
        @include('backend.components.image-upload', [
            'field' => 'business_areas_intro_image_id',
            'label' => __('business-areas.introduction_image'),
            'value' => $settings->business_areas_intro_image_id,
            'focalPointEditable' => true,
        ])
    </div>
    @include('backend.business-areas.localized-fields', [
        'prefix' => 'business-areas-introduction',
        'record' => $settings,
        'fields' => \App\Models\Setting::BUSINESS_AREAS_INTRO_FIELDS,
        'fieldGroups' => [__('business-areas.introduction_copy') => array_keys(\App\Models\Setting::BUSINESS_AREAS_INTRO_FIELDS)],
    ])
</section>
