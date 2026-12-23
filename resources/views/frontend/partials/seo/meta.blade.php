<title>{{ filled($seoTitle ?? null) ? $seoTitle.' · '.$companyName : (isset($pageTitle) ? $pageTitle.' · '.$companyName : ($settings->localized('seo_title') ?? $companyName)) }}</title>
@if ($metaDescription = ($seoDescription ?? null) ?: ($settings->localized('seo_description') ?? $settings->localized('description')))
    <meta name="description" content="{{ $metaDescription }}">
@endif
<link rel="icon" href="{{ $settings->favicon ? route('frontend.branding.image', ['locale' => app()->getLocale(), 'kind' => 'favicon']) : asset('assets/frontend/images/favicon.png') }}">

@section('alternate-links')
    <link rel="canonical" href="{{ route($pageRoute ?? 'frontend.home', ['locale' => app()->getLocale()] + ($publishedParameters[app()->getLocale()] ?? [])) }}">
    @foreach (config('locales.supported') as $code => $language)
        <link rel="alternate" hreflang="{{ $language['lang'] }}" href="{{ route($pageRoute ?? 'frontend.home', ['locale' => $code] + ($publishedParameters[$code] ?? [])) }}">
    @endforeach
    <link rel="alternate" hreflang="x-default" href="{{ route($pageRoute ?? 'frontend.home', ['locale' => config('locales.default')] + ($publishedParameters[config('locales.default')] ?? [])) }}">
@show
