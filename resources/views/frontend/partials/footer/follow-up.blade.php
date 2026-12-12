<aside class="site-footer-cta" id="footer-contact" aria-labelledby="site-footer-cta-title">
    <x-site::container>
        <div class="site-footer-cta__inner">
            <div class="site-footer-cta__intro">
                <span class="site-footer-cta__icon"><x-site::contact-icon type="email" /></span>
                <div>
                    <h2 id="site-footer-cta-title">{{ $settings->localized('footer_follow_up_heading') ?? __('footer.cta_title') }}</h2>
                    <p id="footer-contact-hint">{{ $settings->localized('footer_follow_up_description') ?? __('footer.cta_hint') }}</p>
                </div>
            </div>
            <form class="site-footer-cta__form" method="POST" action="{{ route('frontend.contact.email', ['locale' => app()->getLocale()]) }}">
                @csrf
                <div hidden>
                    <label for="footer-contact-website">{{ __('contact.fields.website') }}</label>
                    <input id="footer-contact-website" type="text" name="website" tabindex="-1" autocomplete="off">
                </div>
                <label for="footer-contact-email">{{ __('contact.fields.email') }}</label>
                <div class="site-footer-cta__fields">
                    <input id="footer-contact-email" type="email" name="email" dir="ltr" autocomplete="email" maxlength="254"
                        autocapitalize="none" spellcheck="false" placeholder="name@example.com" required
                        aria-describedby="footer-contact-hint{{ $errors->footerContact->any() ? ' footer-contact-error' : '' }}"
                        @error('email', 'footerContact') aria-invalid="true" @enderror>
                    <x-site::button type="submit">{{ $settings->localized('footer_follow_up_button_label') ?? __('footer.cta_submit') }}</x-site::button>
                </div>
                @if (session('footer_contact_received'))
                    <p class="site-footer-cta__feedback" role="status">{{ __('footer.cta_received') }}</p>
                @elseif ($errors->footerContact->any())
                    <p id="footer-contact-error" class="site-footer-cta__feedback site-footer-cta__feedback--error" role="alert">
                        {{ $errors->footerContact->first('email') ?: __('contact.invalid') }}
                    </p>
                @endif
            </form>
        </div>
    </x-site::container>
</aside>
