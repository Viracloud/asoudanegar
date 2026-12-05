<section id="contact" class="contact-section" aria-labelledby="contact-title">
    <x-site::container class="contact-layout">
        <div class="contact-information">
            @if ($standalone)
                <h1 id="contact-title">{{ $pageTitle }}</h1>
            @else
                <h2 id="contact-title">{{ $settings->localized('contact_heading') ?? __('contact.title') }}</h2>
            @endif
            @if ($intro = $settings->localized('contact_intro'))
                <p class="contact-copy">{{ $intro }}</p>
            @endif
            @if ($address)
                <address class="contact-copy">{{ $address }}</address>
            @endif
            @if ($hours = $settings->localized('business_hours'))
                <h3>{{ __('contact.fields.business_hours') }}</h3>
                <p class="contact-copy">{{ $hours }}</p>
            @endif
            @if ($contactLinks)
                <ul class="contact-links">
                    @foreach ($contactLinks as $link)
                        <li><a href="{{ $link['href'] }}" dir="{{ $link['dir'] ?? 'auto' }}">{{ $link['label'] }}</a></li>
                    @endforeach
                </ul>
            @endif
            @unless ($standalone)
                <p><a href="{{ route('frontend.contact', ['locale' => app()->getLocale()]) }}">{{ __('contact.page_link') }}</a></p>
            @endunless
        </div>
        @include('frontend.home.sections.contact.form')
    </x-site::container>
</section>
