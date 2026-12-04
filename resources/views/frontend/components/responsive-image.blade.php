@props(['src', 'width', 'height', 'alt', 'srcset' => null, 'sizes' => null, 'eager' => false, 'priority' => false])

<img src="{{ $src }}" alt="{{ $alt }}" width="{{ $width }}" height="{{ $height }}"
    @if ($srcset) srcset="{{ $srcset }}" @endif
    @if ($sizes) sizes="{{ $sizes }}" @endif
    loading="{{ $eager || $priority ? 'eager' : 'lazy' }}"
    @if ($priority) fetchpriority="high" @endif
    decoding="async" {{ $attributes }}>
