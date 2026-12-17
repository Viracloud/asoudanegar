@props(['href' => null, 'variant' => 'primary'])

@php($classes = ['button', 'button--secondary' => $variant === 'secondary', 'button--overlay' => $variant === 'overlay'])

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class($classes) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->class($classes)->merge(['type' => 'button']) }}>{{ $slot }}</button>
@endif
