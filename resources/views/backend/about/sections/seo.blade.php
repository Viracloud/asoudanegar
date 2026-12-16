@php
    $publication = [
        'is_published' => [0 => __('hero.draft'), 1 => __('hero.published')],
        'is_visible' => [0 => __('about.hidden'), 1 => __('about.visible')],
    ];
    $visibility = [
        'banner_subtitle_visible', 'introduction_visible', 'introduction_cta_visible',
        'principles_visible', 'mission_visible', 'vision_visible', 'values_visible',
        'why_visible', 'about_statistics_visible', 'collaboration_visible',
        'collaboration_primary_visible', 'collaboration_secondary_visible',
    ];
@endphp
<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.seo') }}</h2>
    <div class="row g-3 mb-4">
        @foreach ($publication as $field => $options)
            @php($selected = old($field, (int) $about->$field))
            <div class="col-12 col-md-6">
                <label for="{{ $field }}" class="label-custom">{{ __('about.fields.'.$field) }}</label>
                <select id="{{ $field }}" name="{{ $field }}" @class(['form-control-custom', 'is-invalid' => $errors->has($field)])>
                    @foreach ($options as $value => $label)
                        <option value="{{ $value }}" @selected((string) $selected === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
        @foreach ($visibility as $field)
            @php($selected = old($field, (int) $about->$field))
            <div class="col-12 col-md-6">
                <label for="{{ $field }}" class="label-custom">{{ __('about.controls.'.$field) }}</label>
                <select id="{{ $field }}" name="{{ $field }}" @class(['form-control-custom', 'is-invalid' => $errors->has($field)])>
                    <option value="1" @selected((string) $selected === '1')>{{ __('about.visible') }}</option>
                    <option value="0" @selected((string) $selected === '0')>{{ __('about.hidden') }}</option>
                </select>
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>
    @include('backend.components.localized-content-fields', [
        'prefix' => 'about_seo',
        'record' => $about,
        'fields' => array_intersect_key(\App\Models\AboutCompany::FIELDS, array_flip(['seo_title', 'seo_description'])),
        'catalog' => 'about.fields',
        'fieldGroups' => [__('about.sections.seo') => ['seo_title', 'seo_description']],
    ])
</div>
