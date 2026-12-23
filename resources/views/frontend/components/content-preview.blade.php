@props(['summary' => null, 'description' => null, 'lines' => 3])

@php
    $preview = filled($summary) ? $summary : \Illuminate\Support\Str::squish(html_entity_decode(
        strip_tags(preg_replace('~</(?:p|div|li|h[1-6]|tr)>|<br\b[^>]*>~i', ' ', $description ?? '')),
        ENT_QUOTES | ENT_HTML5,
        'UTF-8',
    ));
@endphp

@if (filled($preview))
    <p {{ $attributes->class(['content-preview', 'content-preview--'.$lines]) }}>{{ $preview }}</p>
@endif
