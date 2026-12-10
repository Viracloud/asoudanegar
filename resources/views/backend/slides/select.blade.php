@php($selected = old($field, $value))
<div class="col-12 col-md-6">
    <label class="label-custom" for="{{ $field }}">{{ __('hero.fields.'.$field) }}</label>
    <select class="form-control-custom @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}">
        @foreach ($options as $key => $label)
            <option value="{{ $key }}" @selected((is_scalar($selected) || $selected === null) && (string) $selected === (string) $key)>{{ $label }}</option>
        @endforeach
    </select>
    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
