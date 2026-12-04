@props(['pageRoute' => 'frontend.home', 'publishedParameters' => []])

<nav aria-label="{{ __('common.language') }}" {{ $attributes->class(['language-selector']) }}>
    @foreach (config('locales.supported') as $code => $language)
        @php
            $href = isset($publishedParameters[$code])
                ? route($pageRoute, ['locale' => $code] + $publishedParameters[$code])
                : route('frontend.home', ['locale' => $code]);
        @endphp
        <a href="{{ $href }}" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}"
           @if (app()->isLocale($code)) aria-current="page" @endif>
            {{ $language['label'] }}
        </a>
    @endforeach
</nav>
