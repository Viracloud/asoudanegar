@props(['name', 'label', 'id' => null, 'type' => 'text', 'value' => null])
@php($id ??= $name)

<div class="form-field">
    <label for="{{ $id }}">{{ $label }}</label>
    <input id="{{ $id }}" name="{{ $name }}" type="{{ $type }}" value="{{ old($name, $value) }}"
        @error($name) aria-invalid="true" aria-describedby="{{ $id }}-error" @enderror
        {{ $attributes }}>
    @error($name)
        <p class="form-field__error" id="{{ $id }}-error">{{ $message }}</p>
    @enderror
</div>
