<header class="site-header">
    @include('frontend.partials.header.topbar')
    <x-site::container class="site-navbar">
        <a class="site-brand" aria-label="{{ $companyName }}" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">
            <x-site::responsive-image :src="$brandLogo['src']" :width="$brandLogo['width']" :height="$brandLogo['height']" :alt="$brandLogo['alt'] ?: $companyName" eager />
        </a>
        @if ($navigation ?? [])
            @include('frontend.partials.header.navigation')
        @endif
    </x-site::container>
</header>
