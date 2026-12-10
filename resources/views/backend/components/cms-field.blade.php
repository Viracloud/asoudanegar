@php($submitted = old($field, $value ?? ''))
<div class="{{ $column ?? 'col-12 col-md-6' }} space-y-1">
    <label class="label-custom" for="{{ $field }}">{{ $label ?? __('cms.attributes.'.$field) }}</label>
    @if (($type ?? '') === 'textarea')
        <textarea id="{{ $field }}" name="{{ $field }}" rows="{{ $rows ?? 4 }}"
            @isset($lang) lang="{{ $lang }}" dir="{{ $dir }}" @endisset
            @if ($richText ?? false) data-rich-text @elseif (isset($limit)) maxlength="{{ $limit }}" @endif
            @class(['form-control-custom', 'is-invalid' => $errors->has($field)])>{{ is_scalar($submitted) ? $submitted : '' }}</textarea>
    @else
        <input id="{{ $field }}" name="{{ $field }}" type="{{ $type ?? 'text' }}" value="{{ is_scalar($submitted) ? $submitted : '' }}"
            @isset($lang) lang="{{ $lang }}" dir="{{ $dir }}" @endisset
            @if (in_array($type ?? '', ['url', 'email', 'tel', 'number'])) dir="ltr" @endif
            @isset($limit) maxlength="{{ $limit }}" @endisset
            @if (($type ?? '') === 'number') min="{{ $minimum ?? 0 }}" max="{{ $maximum ?? 100 }}" step="{{ $step ?? 1 }}" required @endif
            @class(['form-control-custom', 'is-invalid' => $errors->has($field)])>
    @endif
    @error($field)<div class="invalid-feedback">{{ $message }}</div>@enderror
</div>
