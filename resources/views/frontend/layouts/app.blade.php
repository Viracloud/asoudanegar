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
            @yield('content')
        </main>
        @include('frontend.partials.footer.index')
        <a class="back-to-top" href="#page-top" aria-label="{{ __('frontend.back_to_top') }}" aria-hidden="true" tabindex="-1" hidden>
            <svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="m6 14 6-6 6 6M12 8v12" /></svg>
        </a>
    </body>
</html>
