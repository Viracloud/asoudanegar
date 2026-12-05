<header class="site-header">
    <x-site::container class="site-header__inner">
        <a class="site-brand" aria-label="{{ $companyName }}" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}">
            <x-site::responsive-image :src="$brandLogo['src']" :width="$brandLogo['width']" :height="$brandLogo['height']" :alt="$brandLogo['alt'] ?: $companyName" eager />
        </a>
        <x-site::language-selector :page-route="$pageRoute ?? 'frontend.home'" :published-parameters="$publishedParameters ?? []" />
        @if ($navigation ?? [])
            @include('frontend.partials.header.navigation')
        @endif
    </x-site::container>
</header>
