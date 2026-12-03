@props(['title'])

<div {{ $attributes->class(['information-card']) }}>
    <h3>{{ $title }}</h3>
    @if ($slot->isNotEmpty())
        <div>{{ $slot }}</div>
    @endif
</div>
