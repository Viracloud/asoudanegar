@php($selected = old($field, (int) $value))
@php($describedBy = $errors->has($field) ? trim(($helpId ?? '').' '.$field.'-error') : ($helpId ?? null))
<div class="col-12 space-y-1">
    <label for="{{ $field }}" class="label-custom">{{ __($label ?? 'quality.'.$field) }}</label>
    <select class="form-control-custom @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}"
        @isset($controls) aria-controls="{{ $controls }}" @endisset
        @if ($describedBy) aria-describedby="{{ $describedBy }}" @endif
        @error($field) aria-invalid="true" @enderror>
        @foreach ($options as $option => $caption)
            <option value="{{ $option }}" @selected(is_scalar($selected) && (string) $selected === (string) $option)>{{ $caption }}</option>
        @endforeach
    </select>
    @error($field)<div class="invalid-feedback" id="{{ $field }}-error">{{ $message }}</div>@enderror
</div>
