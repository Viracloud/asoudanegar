@php
    $collaborationDestinations = [
        '' => __('about.actions.destination_none'),
        'frontend.contact' => __('about.actions.destination_contact'),
        'frontend.services.index' => __('about.actions.destination_services'),
        'frontend.business-areas.index' => __('about.actions.destination_activities'),
    ];
@endphp
<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.collaboration') }}</h2>
    <div class="row g-3 mb-4">
        @include('backend.components.image-upload', [
            'field' => 'collaboration_image_id', 'label' => __('about.fields.collaboration_image_id'), 'value' => $about->collaboration_image_id,
        ])
        @foreach (['primary', 'secondary'] as $button)
            @php($labelField = 'collaboration_'.$button.'_label')
            @php($destinationField = 'collaboration_'.$button.'_destination')
            @php($selectedDestination = old($destinationField, $about->$destinationField))
            <div class="col-12 col-md-6">
                <label for="{{ $destinationField }}" class="label-custom">{{ __('about.fields.'.$destinationField) }}</label>
                <select id="{{ $destinationField }}" name="{{ $destinationField }}" @class(['form-control-custom', 'is-invalid' => $errors->has($destinationField)])>
                    @foreach ($collaborationDestinations as $value => $label)
                        <option value="{{ $value }}" @selected((string) $selectedDestination === (string) $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error($destinationField)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>
    @include('backend.components.localized-content-fields', [
        'prefix' => 'about_collaboration',
        'record' => $about,
        'fields' => array_intersect_key(\App\Models\AboutCompany::FIELDS, array_flip([
            'collaboration_heading', 'collaboration_description',
            'collaboration_primary_label', 'collaboration_secondary_label', 'collaboration_image_alt',
        ])),
        'catalog' => 'about.fields',
        'fieldGroups' => [
            __('about.sections.collaboration') => ['collaboration_heading', 'collaboration_description'],
            __('about.fields.collaboration_image_id') => ['collaboration_image_alt'],
            __('about.primary_cta') => ['collaboration_primary_label', 'collaboration_secondary_label'],
        ],
    ])
</div>
