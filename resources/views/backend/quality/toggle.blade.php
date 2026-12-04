@php($selected = old($field, (int) $value))
<div class="col-12 col-md-6 mb-3">
    <label for="{{ $field }}" class="form-label">{{ __($label ?? 'quality.'.$field) }}</label>
    <select class="form-select @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}" @error($field) aria-describedby="{{ $field }}-error" @enderror>
        @foreach ($options as $option => $caption)
            <option value="{{ $option }}" @selected(is_scalar($selected) && (string) $selected === (string) $option)>{{ $caption }}</option>
        @endforeach
    </select>
    @error($field)<div class="invalid-feedback" id="{{ $field }}-error">{{ $message }}</div>@enderror
</div>
