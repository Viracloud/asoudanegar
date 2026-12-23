<aside class="business-area-detail__sidebar" aria-labelledby="business-area-sidebar-heading">
    <nav aria-labelledby="business-area-sidebar-heading">
        <h2 id="business-area-sidebar-heading">{{ __('business-areas.related_areas') }}</h2>
        <ul class="business-area-detail__links">
            @foreach ($publishedAreas as $publishedArea)
                <li @class(['business-area-detail__link-item', 'is-current' => $publishedArea->is($area)])>
                    <a href="{{ route('frontend.business-areas.show', [
                        'locale' => app()->getLocale(),
                        'slug' => $publishedArea->localized('slug'),
                    ]) }}" @if ($publishedArea->is($area)) aria-current="page" @endif>
                        {{ $publishedArea->localized('title') }}
                    </a>
                </li>
            @endforeach
        </ul>
    </nav>

    @if ($businessAreaContactLinks)
        <section class="business-area-detail__contact" aria-labelledby="business-area-contact-heading">
            <h3 id="business-area-contact-heading">{{ __('business-areas.contact_information') }}</h3>
            <ul>
                @foreach ($businessAreaContactLinks as $contactLink)
                    <li>
                        <a href="{{ $contactLink['href'] }}" dir="{{ $contactLink['dir'] ?? 'ltr' }}">
                            {{ $contactLink['label'] }}
                        </a>
                    </li>
                @endforeach
            </ul>
            <x-site::button variant="secondary" :href="route('frontend.contact', ['locale' => app()->getLocale()])">
                {{ __('contact.title') }}
            </x-site::button>
        </section>
    @endif
</aside>
