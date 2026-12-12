<div class="site-footer__contact">
    <h2>{{ $settings->localized('footer_contact_heading') ?? __('frontend.contact') }}</h2>
    <address>
        <ul class="site-footer__contact-list" role="list">
            @foreach ($footerContactLinks as $link)
                <li>
                    <span class="site-footer__contact-icon"><x-site::contact-icon :type="$link['icon']" /></span>
                    <a href="{{ $link['href'] }}"><bdi dir="{{ $link['dir'] ?? 'auto' }}">{{ $link['label'] }}</bdi></a>
                </li>
            @endforeach
            @if ($address || $footerMapLink)
                <li>
                    <span class="site-footer__contact-icon"><x-site::contact-icon type="location" /></span>
                    <div>
                        @if ($address)<p>{{ $address }}</p>@endif
                        @if ($footerMapLink)
                            <a href="{{ $footerMapLink['href'] }}">{{ $footerMapLink['label'] }}</a>
                        @endif
                    </div>
                </li>
            @endif
            @if ($hours = $settings->localized('business_hours'))
                <li>
                    <span class="site-footer__contact-icon"><x-site::contact-icon type="hours" /></span>
                    <p>{{ $hours }}</p>
                </li>
            @endif
        </ul>
    </address>
</div>
