@props(['pageRoute' => 'frontend.home', 'publishedParameters' => []])

<nav aria-label="{{ __('common.language') }}" {{ $attributes->class(['flex flex-wrap items-center gap-3']) }}>
    @foreach (config('locales.supported') as $code => $language)
        @php
            $href = isset($publishedParameters[$code])
                ? route($pageRoute, ['locale' => $code] + $publishedParameters[$code])
                : route('frontend.home', ['locale' => $code]);
        @endphp
        <a href="{{ $href }}" lang="{{ $language['lang'] }}" dir="{{ $language['dir'] }}"
           @if (app()->isLocale($code)) aria-current="page" @endif
           class="rounded-sm underline underline-offset-4 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 aria-[current=page]:font-semibold">
            {{ $language['label'] }}
        </a>
    @endforeach
</nav>
