@unless (request()->routeIs('frontend.contact'))
    @include('frontend.partials.footer.follow-up')
@endunless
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
                        <ul class="site-footer__social" aria-label="{{ __('cms.tabs.social') }}" role="list">
                            @foreach ($socialLinks as $network => $link)
                                <li>
                                    @isset($link['href'])
                                        <a href="{{ $link['href'] }}" aria-label="{{ $link['label'] }}">
                                            <x-site::social-icon :network="$network" />
                                        </a>
                                    @else
                                        <span role="img" aria-label="{{ $link['label'] }}">
                                            <x-site::social-icon :network="$network" />
                                        </span>
                                    @endisset
                                </li>
                            @endforeach
                        </ul>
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
            <a class="site-footer__back-to-top" href="#page-top" aria-label="{{ __('frontend.back_to_top') }}">
                <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 14 6-6 6 6M12 8v12" /></svg>
                <span>{{ __('frontend.back_to_top') }}</span>
            </a>
            @guest
                <a href="{{ route('login') }}">{{ __('auth.login') }}</a>
            @endguest
        </div>
    </x-site::container>
</footer>
