@if ($hasContact && ! request()->routeIs('frontend.contact'))
    <aside class="site-footer-cta" aria-labelledby="site-footer-cta-title">
        <x-site::container class="site-footer-cta__inner">
            <h2 id="site-footer-cta-title">{{ __('footer.cta_title') }}</h2>
            <x-site::button :href="route('frontend.contact', ['locale' => app()->getLocale()])">{{ __('footer.cta_link') }}</x-site::button>
        </x-site::container>
    </aside>
@endif
<footer class="site-footer" id="site-footer">
    <x-site::container>
        @if ($settings->footer_company_visible || $footerMenu || $footerBusiness || $hasContact)
            <div class="site-footer__grid">
                @if ($settings->footer_company_visible)
                    <div>
                        <a class="site-footer__brand" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">
                            <x-site::responsive-image
                                :src="$logoUrl"
                                :width="$settings->logo?->width ?? 192"
                                :height="$settings->logo?->height ?? 190"
                                alt=""
                            />
                            <span>{{ $companyName }}</span>
                        </a>
                        @if ($intro = $settings->localized('description'))
                            <p>{{ $intro }}</p>
                        @endif
                    </div>
                @endif
                @if ($footerMenu)
                    <nav aria-labelledby="footer-quick-heading">
                        <h2 id="footer-quick-heading">{{ $settings->localized('footer_quick_heading') ?? __('footer.quick') }}</h2>
                        @include('frontend.partials.footer.links', ['links' => $footerMenu])
                    </nav>
                @endif
                @if ($footerBusiness)
                    <nav aria-labelledby="footer-business-heading">
                        <h2 id="footer-business-heading">{{ $settings->localized('footer_business_heading') ?? __('footer.business') }}</h2>
                        @include('frontend.partials.footer.links', ['links' => $footerBusiness])
                    </nav>
                @endif
                @if ($hasContact)
                    <div>
                        <h2>{{ $settings->localized('footer_contact_heading') ?? __('frontend.contact') }}</h2>
                        <address>
                            @if ($address)<p>{{ $address }}</p>@endif
                            @if ($hours = $settings->localized('business_hours'))<p>{{ $hours }}</p>@endif
                            @if ($contactLinks)
                                @include('frontend.partials.footer.links', ['links' => $contactLinks])
                            @endif
                        </address>
                    </div>
                @endif
            </div>
        @endif
        <div class="site-footer__bottom">
            <p>© {{ now()->year }} · {{ $settings->localized('footer_copyright') ?? __('footer.rights') }}</p>
            @auth
                <a href="{{ route('dashboard') }}">{{ __('backend.dashboard') }}</a>
            @else
                <a href="{{ route('login') }}">{{ __('auth.login') }}</a>
            @endauth
        </div>
    </x-site::container>
</footer>
