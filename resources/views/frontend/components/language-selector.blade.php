@props(['pageRoute' => 'frontend.home', 'publishedParameters' => []])

@php
    $languages = config('locales.supported');
    $currentLanguage = $languages[app()->getLocale()];
@endphp

<details {{ $attributes->class(['language-selector']) }}>
    <summary aria-label="{{ __('common.language') }}: {{ $currentLanguage['label'] }}">
        <span lang="{{ $currentLanguage['lang'] }}" dir="{{ $currentLanguage['dir'] }}">{{ $currentLanguage['label'] }}</span>
        <span class="site-nav-chevron" aria-hidden="true"></span>
    </summary>
    <nav class="language-selector__options" aria-label="{{ __('common.language') }}">
        @foreach ($languages as $code => $language)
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
</details>
