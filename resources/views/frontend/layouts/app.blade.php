<!DOCTYPE html>
<html lang="{{ config('locales.supported')[app()->getLocale()]['lang'] }}" dir="{{ config('locales.supported')[app()->getLocale()]['dir'] }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        @include('frontend.partials.seo.meta')
        @vite(['resources/css/frontend/site.css', 'resources/js/frontend/navigation.js'])
        @if (count($slides ?? []) > 1)
            @vite('resources/js/frontend/hero.js')
        @endif
    </head>
    <body id="page-top" data-theme="{{ $theme }}">
        <a class="skip-link" href="#main-content">{{ __('frontend.skip_to_content') }}</a>
        @include('frontend.partials.header.index')
        <main id="main-content" tabindex="-1">
            @if (($pageRoute ?? 'frontend.home') !== 'frontend.home')
                <div class="page-cover-wrap">
                    @include('frontend.partials.page-cover')
                    @unless (isset($pageBanner))
                        @include('frontend.partials.page-breadcrumb')
                    @endunless
                </div>
                @unless (isset($pageBanner))
                    <h1 class="page-title-sr" id="page-heading">{{ $pageTitle ?? __('frontend.home') }}</h1>
                @endunless
            @endif
            @yield('content')
        </main>
        @include('frontend.partials.footer.index')
        <button class="back-to-top" type="button" data-scroll-progress data-label="{{ __('frontend.back_to_top') }}"
            aria-label="{{ __('frontend.back_to_top') }}" aria-hidden="true" tabindex="-1" hidden>
            <svg viewBox="0 0 48 48" aria-hidden="true" focusable="false">
                <circle class="back-to-top__track" cx="24" cy="24" r="20" />
                <circle class="back-to-top__progress" cx="24" cy="24" r="20" />
                <path class="back-to-top__arrow" d="m18 25 6-6 6 6M24 19v13" />
            </svg>
        </button>
    </body>
</html>
