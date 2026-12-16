@php
    $whyItems = old('why_items');
    $whyItems = is_array($whyItems) ? $whyItems : ($about->why_items ?? []);
    $whyNextIndex = $whyItems ? max(array_map('intval', array_keys($whyItems))) + 1 : 0;
@endphp
<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.why') }}</h2>
    <div class="row g-3 mb-4">
        @include('backend.components.image-upload', [
            'field' => 'secondary_image_id', 'label' => __('about.fields.secondary_image_id'), 'value' => $about->secondary_image_id,
        ])
    </div>
    @include('backend.components.localized-content-fields', [
        'prefix' => 'about_why',
        'record' => $about,
        'fields' => array_intersect_key(\App\Models\AboutCompany::FIELDS, array_flip([
            'why_eyebrow', 'why_heading', 'why_introduction', 'secondary_image_alt',
        ])),
        'catalog' => 'about.fields',
        'fieldGroups' => [
            __('about.sections.why') => ['why_eyebrow', 'why_heading', 'why_introduction'],
            __('about.fields.secondary_image_id') => ['secondary_image_alt'],
        ],
    ])

    <div @class(['mt-4', 'is-invalid' => $errors->has('why_items')]) data-cms-repeater data-repeater-name="why_items" data-repeater-id="why_items" data-repeater-limit="12" data-repeater-next="{{ $whyNextIndex }}">
        <h3 class="section-title">{{ __('about.fields.why_items') }}</h3>
        <input type="hidden" name="why_items_present" value="1">
        <div data-repeater-list aria-live="polite">
            @foreach ($whyItems as $index => $item)
                @include('backend.about.partials.why-item', ['index' => $index, 'item' => $item, 'isTemplate' => false])
            @endforeach
        </div>
        <template data-repeater-template>
            @include('backend.about.partials.why-item', ['index' => '__INDEX__', 'item' => [], 'isTemplate' => true])
        </template>
        <button class="btn btn-outline-primary mt-2" type="button" data-repeater-add>{{ __('about.actions.add_item') }}</button>
        @error('why_items')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>
