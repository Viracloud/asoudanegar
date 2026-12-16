<section class="card-custom-p mb-4" aria-labelledby="business-areas-cover-settings">
    <h2 class="section-title" id="business-areas-cover-settings">{{ __('business-areas.cover_settings') }}</h2>
    <p>{{ __('business-areas.cover_settings_hint') }}</p>
    <p><a href="{{ route('backend.settings.edit') }}">{{ __('business-areas.manage_cover_image') }}</a></p>
    @include('backend.business-areas.localized-fields', [
        'prefix' => 'business-areas-cover',
        'record' => $settings,
        'fields' => ['activities_heading' => 160, 'activities_intro' => 500],
        'fieldGroups' => [__('business-areas.cover_copy') => ['activities_heading', 'activities_intro']],
    ])
    <div class="form-check mb-3">
        <input type="hidden" name="activities_intro_visible" value="0">
        <input type="checkbox" class="form-check-input" id="activities_intro_visible" name="activities_intro_visible" value="1"
            @checked(old('activities_intro_visible', $settings->activities_intro_visible))>
        <label class="form-check-label" for="activities_intro_visible">{{ __('business-areas.cover_subtitle_visible') }}</label>
        @error('activities_intro_visible')<div class="text-danger">{{ $message }}</div>@enderror
    </div>
</section>
