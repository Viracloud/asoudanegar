<div class="contact-information">
    @if ($address || $footerMapLink)
        <div class="contact-card">
            <span class="contact-card__icon"><x-site::contact-icon type="location" /></span>
            <div>
                <h2>{{ __('cms.attributes.address') }}</h2>
                @if ($address)<address>{{ $address }}</address>@endif
                @if ($footerMapLink)
                    <a href="{{ $footerMapLink['href'] }}" target="_blank" rel="noopener noreferrer">{{ $footerMapLink['label'] }}</a>
                @endif
            </div>
        </div>
    @endif

    @foreach ($contactGroups as $icon => $links)
        <div class="contact-card">
            <span class="contact-card__icon"><x-site::contact-icon :type="$icon" /></span>
            <div>
                <h2>{{ __('contact.fields.'.$icon) }}</h2>
                <ul class="contact-card__links" role="list">
                    @foreach ($links as $link)
                        <li><a href="{{ $link['href'] }}"><bdi dir="{{ $link['dir'] ?? 'auto' }}">{{ $link['label'] }}</bdi></a></li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endforeach

    @if ($businessHours)
        <div class="contact-card">
            <span class="contact-card__icon"><x-site::contact-icon type="hours" /></span>
            <div>
                <h2>{{ __('contact.fields.business_hours') }}</h2>
                <p>{{ $businessHours }}</p>
            </div>
        </div>
    @endif

    @if ($contactSocials)
        <div class="contact-card">
            <span class="contact-card__icon"><x-site::contact-icon type="website" /></span>
            <div>
                <h2>{{ __('cms.tabs.social') }}</h2>
                <ul class="contact-socials" role="list">
                    @foreach ($contactSocials as $network => $link)
                        <li>
                            <a href="{{ $link['href'] }}" aria-label="{{ $link['label'] }}" target="_blank" rel="noopener noreferrer">
                                <x-site::social-icon :network="$network" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </div>
        </div>
    @endif
</div>
