@php
    $multiple = $field === 'gallery';
    $input = $multiple ? 'gallery_uploads' : $field.'_upload';
    $existing = $multiple ? $value : array_filter([$value]);
    $messages = $errors->get($input.'*');
    $messages = array_merge($messages, $errors->get($field));
@endphp
<div class="{{ $multiple ? 'col-12' : 'col-12 col-md-6' }}" data-image-upload>
    <label class="label-custom" for="{{ $input }}">{{ $label ?? __('cms.attributes.'.$field) }}</label>
    <input type="file" class="form-control-custom @if ($messages) is-invalid @endif"
        id="{{ $input }}" name="{{ $input }}{{ $multiple ? '[]' : '' }}"
        accept="image/jpeg,image/png,image/webp" @if ($multiple) multiple @endif
        aria-describedby="{{ $input }}-help{{ $messages ? ' '.$input.'-errors' : '' }}">
    <p class="form-text" id="{{ $input }}-help">
        {{ __('cms.upload_limits', ['size' => config('media.max_kilobytes'), 'width' => config('media.max_width'), 'height' => config('media.max_height')]) }}
        @if ($multiple) {{ __('cms.gallery_limit') }} @endif
    </p>
    @if ($messages)
        <ul class="invalid-feedback" id="{{ $input }}-errors">
            @foreach (\Illuminate\Support\Arr::flatten($messages) as $message)
                <li>{{ $message }}</li>
            @endforeach
        </ul>
    @endif
    <div class="d-flex flex-wrap gap-3" data-upload-previews></div>
    <div class="d-flex flex-wrap gap-3" data-existing-images>
        @foreach ($existing as $imageId)
            @php($remove = $multiple ? 'gallery_remove['.$imageId.']' : 'remove_'.$field)
            <div>
                <img class="cms-picker-preview {{ $previewClass ?? '' }}" src="{{ route('backend.media.preview', $imageId) }}" alt="">
                <label class="form-check d-block">
                    <input class="form-check-input" type="checkbox" name="{{ $remove }}" value="1"
                        @checked(old($multiple ? 'gallery_remove.'.$imageId : $remove))>
                    {{ __('cms.remove_image') }} @if ($multiple) (#{{ $imageId }}) @endif
                </label>
            </div>
        @endforeach
    </div>
    @if (! $multiple && $value && ($focalPointEditable ?? false))
        <a class="d-inline-block mt-2" href="{{ route('backend.media.edit', $value) }}">{{ __('cms.edit_focal_point') }}</a>
    @endif
    <button type="button" class="btn btn-sm btn-outline-secondary mt-2" data-clear-upload hidden>{{ __('cms.clear_upload') }}</button>
</div>
