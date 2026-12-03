<a href="{{ $link['href'] }}" @class(['site-nav-link', 'site-nav-link--featured' => $link['cta']])
    @if ($link['current']) aria-current="{{ $link['current'] }}" data-current-page @endif
    @if ($link['anchor']) data-nav-anchor="{{ $link['anchor'] }}" @endif
    @if ($link['newWindow']) target="_blank" rel="noopener noreferrer" @endif>
    {{ $link['label'] }}
</a>
