@php
    $aboutStatistics = old('about_statistics');
    $aboutStatistics = is_array($aboutStatistics) ? $aboutStatistics : ($about->about_statistics ?? []);
    $statisticsNextIndex = $aboutStatistics ? max(array_map('intval', array_keys($aboutStatistics))) + 1 : 0;
@endphp
<div class="card-custom-p mb-4">
    <h2 class="section-title">{{ __('about.sections.statistics') }}</h2>
    <p>{{ __('about.publish_hint') }}</p>
    <div @class(['is-invalid' => $errors->has('about_statistics')]) data-cms-repeater data-repeater-name="about_statistics" data-repeater-id="about_statistics" data-repeater-limit="8" data-repeater-next="{{ $statisticsNextIndex }}">
        <h3 class="section-title">{{ __('about.fields.about_statistics') }}</h3>
        <input type="hidden" name="about_statistics_present" value="1">
        <div data-repeater-list aria-live="polite">
            @foreach ($aboutStatistics as $index => $item)
                @include('backend.about.partials.statistic-item', ['index' => $index, 'item' => $item, 'isTemplate' => false])
            @endforeach
        </div>
        <template data-repeater-template>
            @include('backend.about.partials.statistic-item', ['index' => '__INDEX__', 'item' => [], 'isTemplate' => true])
        </template>
        <button class="btn btn-outline-primary mt-2" type="button" data-repeater-add>{{ __('about.actions.add_item') }}</button>
        @error('about_statistics')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
    </div>
</div>
