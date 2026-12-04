<div class="form-check d-flex align-items-center gap-2 ps-0 mt-3">
    <input type="hidden" name="{{ $field }}" value="0">
    <input id="{{ $field }}" name="{{ $field }}" type="checkbox" value="1" class="form-check-input m-0 flex-shrink-0" @checked(old($field, $value) == 1)>
    <label class="form-check-label" for="{{ $field }}">{{ __('navigation.attributes.'.$field) }}</label>
</div>
