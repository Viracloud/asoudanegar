<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.banner') }}</h2>
    <p>{{ __('about.publish_hint') }}</p>
    <p class="form-text">{{ __('about.actions.shared_banner_hint') }}</p>
    @if ($pageCover)
        <figure class="mb-3">
            <img class="cms-picker-preview" src="{{ route('backend.media.preview', $pageCover) }}" alt="">
            <figcaption class="form-text">{{ __('about.actions.shared_banner_hint') }}</figcaption>
        </figure>
    @endif
    <div class="row g-3 mb-4">
        @include('backend.components.image-upload', [
            'field' => 'banner_image_id', 'label' => __('about.fields.banner_image_id'), 'value' => $about->banner_image_id,
            'focalPointEditable' => true,
        ])
    </div>
    @include('backend.components.localized-content-fields', [
        'prefix' => 'about_banner',
        'record' => $about,
        'fields' => array_intersect_key(\App\Models\AboutCompany::FIELDS, array_flip(['banner_title', 'banner_subtitle'])),
        'catalog' => 'about.fields',
        'fieldGroups' => [__('about.sections.banner') => ['banner_title', 'banner_subtitle']],
    ])
</div>
