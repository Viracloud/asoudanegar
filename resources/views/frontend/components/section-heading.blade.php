@props(['title', 'description' => null])

<div {{ $attributes->class(['section-heading']) }}>
    <h2>{{ $title }}</h2>
    @if ($description)
        <p>{{ $description }}</p>
    @endif
</div>
