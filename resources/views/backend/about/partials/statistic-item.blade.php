<fieldset class="card-custom-p mb-3 about-repeater__item" data-repeater-item data-index="{{ $index }}">
    <legend class="h5">{{ __('about.actions.statistic') }} <span data-item-number>{{ is_numeric($index) ? $index + 1 : '' }}</span></legend>
    <div class="row g-3">
        <div class="col-12 col-md-4">
            <label class="label-custom" for="about_statistics_{{ $index }}_value">{{ __('about.fields.statistic_value') }}</label>
            <input @class(['form-control-custom', 'is-invalid' => $errors->has('about_statistics.'.$index.'.value')]) type="text" id="about_statistics_{{ $index }}_value"
                name="about_statistics[{{ $index }}][value]" data-repeater-field="value"
                value="{{ old('about_statistics.'.$index.'.value', $item['value'] ?? '') }}" maxlength="20" dir="auto">
            @if (! $isTemplate)
                @error('about_statistics.'.$index.'.value')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
            @endif
        </div>
        <div class="col-12 col-md-4">
            <label class="label-custom" for="about_statistics_{{ $index }}_prefix">{{ __('about.prefix') }}</label>
            <input class="form-control-custom" type="text" id="about_statistics_{{ $index }}_prefix"
                name="about_statistics[{{ $index }}][prefix]" data-repeater-field="prefix"
                value="{{ old('about_statistics.'.$index.'.prefix', $item['prefix'] ?? '') }}" maxlength="8" dir="auto">
        </div>
        <div class="col-12 col-md-4">
            <label class="label-custom" for="about_statistics_{{ $index }}_suffix">{{ __('about.suffix') }}</label>
            <input class="form-control-custom" type="text" id="about_statistics_{{ $index }}_suffix"
                name="about_statistics[{{ $index }}][suffix]" data-repeater-field="suffix"
                value="{{ old('about_statistics.'.$index.'.suffix', $item['suffix'] ?? '') }}" maxlength="8" dir="auto">
        </div>
        @foreach (config('locales.supported') as $locale => $language)
            @php($field = 'label_'.$locale)
            @php($id = 'about_statistics_'.$index.'_'.$field)
            <div class="col-12 col-md-4">
                <label class="label-custom" for="{{ $id }}" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
                    {{ __('about.fields.statistic_label') }} ({{ $language['label'] }})
                </label>
                <input @class(['form-control-custom', 'is-invalid' => $errors->has('about_statistics.'.$index.'.'.$field)]) type="text" id="{{ $id }}" name="about_statistics[{{ $index }}][{{ $field }}]"
                    data-repeater-field="{{ $field }}" value="{{ old('about_statistics.'.$index.'.'.$field, $item[$field] ?? '') }}"
                    maxlength="160" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
                @if (! $isTemplate)
                    @error('about_statistics.'.$index.'.'.$field)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @endif
            </div>
        @endforeach
        <div class="col-12 col-md-6">
            <label class="label-custom" for="about_statistics_{{ $index }}_icon">{{ __('about.fields.mission_icon') }}</label>
            <select class="form-control-custom" id="about_statistics_{{ $index }}_icon" name="about_statistics[{{ $index }}][icon]" data-repeater-field="icon">
                @foreach (\App\Models\AboutCompany::ICONS as $icon)
                    <option value="{{ $icon }}" @selected(($item['icon'] ?? 'globe') === $icon)>{{ __('about.icons.'.$icon) }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-12 col-md-6">
            <label class="label-custom" for="about_statistics_{{ $index }}_visible">{{ __('about.visible') }}</label>
            <select class="form-control-custom" id="about_statistics_{{ $index }}_visible" name="about_statistics[{{ $index }}][visible]" data-repeater-field="visible">
                <option value="1" @selected((string) old('about_statistics.'.$index.'.visible', $item['visible'] ?? 1) === '1')>{{ __('about.visible') }}</option>
                <option value="0" @selected((string) old('about_statistics.'.$index.'.visible', $item['visible'] ?? 1) === '0')>{{ __('about.hidden') }}</option>
            </select>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3" role="group" aria-label="{{ __('about.actions.statistic') }}">
        <button class="btn btn-sm btn-outline-secondary" type="button" data-repeater-up aria-label="{{ __('about.actions.move_up') }}">↑ {{ __('about.actions.move_up') }}</button>
        <button class="btn btn-sm btn-outline-secondary" type="button" data-repeater-down aria-label="{{ __('about.actions.move_down') }}">↓ {{ __('about.actions.move_down') }}</button>
        <button class="btn btn-sm btn-outline-danger" type="button" data-repeater-remove>{{ __('about.actions.remove_item') }}</button>
    </div>
</fieldset>
