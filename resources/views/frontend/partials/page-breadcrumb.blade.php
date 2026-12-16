<nav @class(['page-breadcrumb', 'page-breadcrumb--about' => $aboutBanner ?? false]) aria-label="{{ __('frontend.breadcrumb') }}">
    <ol>
        <li><a href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">{{ __('frontend.home') }}</a></li>
        <li aria-current="page">{{ $pageTitle ?? __('frontend.home') }}</li>
    </ol>
</nav>
