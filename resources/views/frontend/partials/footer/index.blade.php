@if ($hasContact && ! request()->routeIs('frontend.contact'))
    <aside class="site-footer-cta" aria-labelledby="site-footer-cta-title">
        <x-site::container>
            <div class="site-footer-cta__inner">
                <h2 id="site-footer-cta-title">{{ __('footer.cta_title') }}</h2>
                <x-site::button :href="route('frontend.contact', ['locale' => app()->getLocale()])">{{ __('footer.cta_link') }}</x-site::button>
            </div>
        </x-site::container>
    </aside>
@endif
<footer class="site-footer" id="site-footer">
    <x-site::container>
        @if ($settings->footer_company_visible || $footerMenu || $footerBusiness || $hasContact)
            <div class="site-footer__grid">
                @if ($settings->footer_company_visible)
                    <div class="site-footer__company">
                        <a @class(['site-footer__brand', 'site-footer__brand--light' => ! $footerLogo['dark']]) aria-label="{{ $companyName }}" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">
                            <x-site::responsive-image :src="$footerLogo['src']" :width="$footerLogo['width']" :height="$footerLogo['height']" :alt="$footerLogo['alt'] ?: $companyName" />
                        </a>
                        @if ($intro = $settings->localized('description'))
                            <p class="site-footer__intro">{{ $intro }}</p>
                        @endif
                        @if ($footerSocialLinks)
                            <ul class="site-footer__social" aria-label="{{ __('cms.tabs.social') }}" role="list">
                                @foreach ($footerSocialLinks as $network => $link)
                                    <li>
                                        <a href="{{ $link['href'] }}" aria-label="{{ $link['label'] }}">
                                            <x-site::social-icon :network="$network" />
                                        </a>
                                    </li>
                                @endforeach
                            </ul>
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
                    @include('frontend.partials.footer.contact')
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
