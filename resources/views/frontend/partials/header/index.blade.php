<header class="site-header">
    @include('frontend.partials.header.topbar')
    <x-site::container class="site-navbar">
        <a class="site-brand" aria-label="{{ $companyName }}" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">
            <x-site::responsive-image :src="$brandLogo['src']" :width="$brandLogo['width']" :height="$brandLogo['height']" :alt="$brandLogo['alt'] ?: $companyName" eager />
        </a>
        @if ($navigation ?? [])
            @include('frontend.partials.header.navigation')
        @endif
        @if ($settings->brochure_path)
            <a class="site-brochure" href="{{ route('frontend.brochure.download', ['locale' => app()->getLocale()]) }}">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M12 3v12m0 0 4-4m-4 4-4-4M5 17v3h14v-3" />
                </svg>
                <span>{{ __('navigation.download_brochure') }}</span>
            </a>
        @endif
    </x-site::container>
</header>
