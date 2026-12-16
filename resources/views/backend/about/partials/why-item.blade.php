<fieldset class="card-custom-p mb-3 about-repeater__item" data-repeater-item data-index="{{ $index }}">
    <legend class="h5">{{ __('about.actions.why_item') }} <span data-item-number>{{ is_numeric($index) ? $index + 1 : '' }}</span></legend>
    <div class="row g-3">
        @foreach (config('locales.supported') as $locale => $language)
            @php($field = 'label_'.$locale)
            @php($name = 'why_items['.$index.']['.$field.']')
            @php($id = 'why_items_'.$index.'_'.$field)
            <div class="col-12 col-md-4">
                <label class="label-custom" for="{{ $id }}" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
                    {{ __('about.actions.why_item') }} ({{ $language['label'] }})
                </label>
                <input @class(['form-control-custom', 'is-invalid' => $errors->has('why_items.'.$index.'.'.$field)]) type="text" id="{{ $id }}" name="{{ $name }}"
                    data-repeater-field="{{ $field }}" value="{{ old('why_items.'.$index.'.'.$field, $item[$field] ?? '') }}"
                    maxlength="200" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}">
                @if (! $isTemplate)
                    @error('why_items.'.$index.'.'.$field)<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
                @endif
            </div>
        @endforeach
        <div class="col-12 col-md-4">
            <label class="label-custom" for="why_items_{{ $index }}_visible">{{ __('about.visible') }}</label>
            <select class="form-control-custom" id="why_items_{{ $index }}_visible" name="why_items[{{ $index }}][visible]" data-repeater-field="visible">
                <option value="1" @selected((string) old('why_items.'.$index.'.visible', $item['visible'] ?? 1) === '1')>{{ __('about.visible') }}</option>
                <option value="0" @selected((string) old('why_items.'.$index.'.visible', $item['visible'] ?? 1) === '0')>{{ __('about.hidden') }}</option>
            </select>
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2 mt-3" role="group" aria-label="{{ __('about.actions.why_item') }}">
        <button class="btn btn-sm btn-outline-secondary" type="button" data-repeater-up aria-label="{{ __('about.actions.move_up') }}">↑ {{ __('about.actions.move_up') }}</button>
        <button class="btn btn-sm btn-outline-secondary" type="button" data-repeater-down aria-label="{{ __('about.actions.move_down') }}">↓ {{ __('about.actions.move_down') }}</button>
        <button class="btn btn-sm btn-outline-danger" type="button" data-repeater-remove>{{ __('about.actions.remove_item') }}</button>
    </div>
</fieldset>
