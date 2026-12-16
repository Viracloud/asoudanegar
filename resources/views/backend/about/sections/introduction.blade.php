@php
    $destinations = [
        '' => __('about.actions.destination_none'),
        'frontend.about' => __('about.title'),
        'frontend.contact' => __('about.actions.destination_contact'),
    ];
    $ctaDestination = old('cta_destination', $about->cta_destination);
@endphp
<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.introduction') }}</h2>
    <div class="row g-3 mb-4">
        @include('backend.components.image-upload', [
            'field' => 'primary_image_id', 'label' => __('about.fields.primary_image_id'), 'value' => $about->primary_image_id,
        ])
        <div class="col-12 col-md-6">
            <label for="cta_destination" class="label-custom">{{ __('about.fields.cta_destination') }}</label>
            <select id="cta_destination" name="cta_destination" @class(['form-control-custom', 'is-invalid' => $errors->has('cta_destination')])>
                @foreach ($destinations as $value => $label)
                    <option value="{{ $value }}" @selected((string) $ctaDestination === (string) $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('cta_destination')<div class="invalid-feedback">{{ $message }}</div>@enderror
        </div>
    </div>
    @include('backend.components.localized-content-fields', [
        'prefix' => 'about_introduction',
        'record' => $about,
        'fields' => array_intersect_key(\App\Models\AboutCompany::FIELDS, array_flip([
            'eyebrow', 'heading', 'introduction', 'description', 'cta_label', 'primary_image_alt',
        ])),
        'catalog' => 'about.fields',
        'fieldGroups' => [
            __('cms.main_details') => ['eyebrow', 'heading', 'introduction', 'description'],
            __('about.fields.primary_image_id') => ['primary_image_alt'],
            __('about.primary_cta') => ['cta_label'],
        ],
    ])
</div>
