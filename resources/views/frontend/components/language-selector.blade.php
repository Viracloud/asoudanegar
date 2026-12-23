@props(['pageRoute' => 'frontend.home', 'publishedParameters' => []])

<nav {{ $attributes->class(['language-selector']) }} aria-label="{{ __('common.language') }}">
    @foreach (config('locales.supported') as $code => $language)
        @php
            $href = isset($publishedParameters[$code])
                ? route($pageRoute, ['locale' => $code] + $publishedParameters[$code])
                : route('frontend.home', ['locale' => $code]);
        @endphp
        <a href="{{ $href }}" lang="{{ $language['lang'] }}" hreflang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}"
            @if (app()->isLocale($code)) aria-current="page" @endif>
            {{ ['fa' => 'دری', 'ps' => 'پښتو', 'en' => 'English'][$code] }}
        </a>
    @endforeach
</nav>
