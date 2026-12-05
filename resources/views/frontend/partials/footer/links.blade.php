<ul class="site-footer__links" role="list">
    @foreach ($links as $link)
        <li>
            <a href="{{ $link['href'] }}"
                @isset($link['dir']) dir="{{ $link['dir'] }}" @endisset
                @if ($link['current'] ?? false) aria-current="{{ $link['current'] }}" @endif
                @if ($link['newWindow'] ?? false) target="_blank" rel="noopener noreferrer" @endif>
                {{ $link['label'] }}
            </a>
            @if ($link['children'] ?? [])
                @include('frontend.partials.footer.links', ['links' => $link['children']])
            @endif
        </li>
    @endforeach
</ul>
