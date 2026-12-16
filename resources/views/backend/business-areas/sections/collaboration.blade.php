<section class="card-custom-p mb-4" aria-labelledby="business-areas-collaboration-settings">
    <h2 class="section-title" id="business-areas-collaboration-settings">{{ __('business-areas.collaboration') }}</h2>
    <p>{{ __('business-areas.optional_section_hint') }}</p>
    <div class="form-check mb-3">
        <input type="hidden" name="business_areas_collaboration_visible" value="0">
        <input type="checkbox" class="form-check-input" id="business_areas_collaboration_visible" name="business_areas_collaboration_visible" value="1"
            @checked(old('business_areas_collaboration_visible', $settings->business_areas_collaboration_visible))>
        <label class="form-check-label" for="business_areas_collaboration_visible">{{ __('business-areas.collaboration_visible') }}</label>
        @error('business_areas_collaboration_visible')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
    <div class="row g-3 mb-3">
        @include('backend.components.image-upload', [
            'field' => 'business_areas_collaboration_image_id',
            'label' => __('business-areas.collaboration_image'),
            'value' => $settings->business_areas_collaboration_image_id,
            'focalPointEditable' => true,
        ])
        @foreach ([
            'business_areas_collaboration_primary_destination' => __('business-areas.primary_destination'),
            'business_areas_collaboration_secondary_destination' => __('business-areas.secondary_destination'),
        ] as $field => $label)
            @php($selected = old($field, $settings->$field ?? ($field === 'business_areas_collaboration_primary_destination' ? 'frontend.contact' : '')))
            <div class="col-12 col-md-6">
                <label class="label-custom" for="{{ $field }}">{{ $label }}</label>
                <select class="form-control-custom @error($field) is-invalid @enderror" id="{{ $field }}" name="{{ $field }}">
                    <option value="">{{ __('business-areas.no_destination') }}</option>
                    @foreach ([
                        'frontend.contact' => __('business-areas.destination_contact'),
                        'frontend.services.index' => __('business-areas.destination_services'),
                        'frontend.business-areas.index' => __('business-areas.destination_activities'),
                    ] as $destination => $destinationLabel)
                        <option value="{{ $destination }}" @selected($selected === $destination)>{{ $destinationLabel }}</option>
                    @endforeach
                </select>
                @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>
    @include('backend.business-areas.localized-fields', [
        'prefix' => 'business-areas-collaboration',
        'record' => $settings,
        'fields' => \App\Models\Setting::BUSINESS_AREAS_COLLABORATION_FIELDS,
        'fieldGroups' => [__('business-areas.collaboration_copy') => array_keys(\App\Models\Setting::BUSINESS_AREAS_COLLABORATION_FIELDS)],
    ])
</section>
