<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.principles') }}</h2>
    <div class="row g-3 mb-4">
        @foreach (['mission', 'vision', 'values'] as $principle)
            @php($iconField = $principle.'_icon')
            <div class="col-12 col-md-4">
                <label for="{{ $iconField }}" class="label-custom">{{ __('about.fields.'.$iconField) }}</label>
                <select id="{{ $iconField }}" name="{{ $iconField }}" @class(['form-control-custom', 'is-invalid' => $errors->has($iconField)])>
                    @foreach (\App\Models\AboutCompany::ICONS as $icon)
                        <option value="{{ $icon }}" @selected(old($iconField, $about->$iconField) === $icon)>{{ __('about.icons.'.$icon) }}</option>
                    @endforeach
                </select>
                @error($iconField)<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
        @endforeach
    </div>
    @include('backend.components.localized-content-fields', [
        'prefix' => 'about_principles',
        'record' => $about,
        'fields' => array_intersect_key(\App\Models\AboutCompany::FIELDS, array_flip([
            'mission_title', 'mission', 'vision_title', 'vision', 'values_title', 'values',
        ])),
        'catalog' => 'about.fields',
        'fieldGroups' => [
            __('about.fields.mission') => ['mission_title', 'mission'],
            __('about.fields.vision') => ['vision_title', 'vision'],
            __('about.fields.values') => ['values_title', 'values'],
        ],
    ])
</div>
