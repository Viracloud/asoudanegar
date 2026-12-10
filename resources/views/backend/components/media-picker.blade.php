@php($selected = old($field, $value))
<div class="col-12 col-md-6" data-media-picker>
    <label class="form-label" for="{{ $field }}">{{ $label ?? __('cms.attributes.'.$field) }}</label>
    <select class="form-select @error($field) is-invalid @enderror" name="{{ $field }}" id="{{ $field }}">
        <option value="">{{ __('cms.no_image') }}</option>
        @foreach ($images as $image)
            <option value="{{ $image->id }}" data-preview="{{ route('backend.media.preview', $image) }}"
                @selected(is_scalar($selected) && (string) $selected === (string) $image->id)>
                {{ $image->original_name }} (#{{ $image->id }})
            </option>
        @endforeach
    </select>
    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
    <img @class(['cms-picker-preview mt-2', $previewClass ?? '']) alt="" aria-hidden="true" hidden>
</div>
