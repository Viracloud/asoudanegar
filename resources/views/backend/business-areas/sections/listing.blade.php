<section class="card-custom-p mb-4" aria-labelledby="business-areas-listing-settings">
    <h2 class="section-title" id="business-areas-listing-settings">{{ __('business-areas.listing') }}</h2>
    @include('backend.business-areas.localized-fields', [
        'prefix' => 'business-areas-listing',
        'record' => $settings,
        'fields' => \App\Models\Setting::BUSINESS_AREAS_LIST_FIELDS,
        'fieldGroups' => [__('business-areas.listing_copy') => array_keys(\App\Models\Setting::BUSINESS_AREAS_LIST_FIELDS)],
    ])
</section>
