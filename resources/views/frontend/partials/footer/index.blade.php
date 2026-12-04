<footer class="site-footer" id="site-footer">
    <x-site::container class="site-footer__inner">
        <div>
            <p class="site-footer__brand">{{ $companyName }}</p>
            @if ($address)
                <p>{{ $address }}</p>
            @endif
        </div>
        @if ($contactLinks)
            <ul class="site-footer__links" aria-label="{{ __('frontend.contact') }}">
                @foreach ($contactLinks as $link)
                    <li><a href="{{ $link['href'] }}" @isset($link['dir']) dir="{{ $link['dir'] }}" @endisset>{{ $link['label'] }}</a></li>
                @endforeach
            </ul>
        @endif
        @auth
            <a href="{{ route('dashboard') }}">{{ __('backend.dashboard') }}</a>
        @else
            <a href="{{ route('login') }}">{{ __('auth.login') }}</a>
        @endauth
    </x-site::container>
</footer>
