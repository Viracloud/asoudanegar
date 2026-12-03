<header class="site-header">
    <x-site::container class="site-header__inner">
        <a class="site-brand" href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}" aria-labelledby="site-brand-name">
            <x-site::responsive-image
                :src="$settings->logo ? route('frontend.branding.image', ['locale' => app()->getLocale(), 'kind' => 'logo']) : asset('assets/frontend/images/brand-logo.png')"
                :width="$settings->logo?->width ?? 192"
                :height="$settings->logo?->height ?? 190"
                :alt="$settings->logo?->alt() ?? ''"
                eager
            />
            <span id="site-brand-name">{{ $companyName }}</span>
        </a>
        <x-site::language-selector :page-route="$pageRoute ?? 'frontend.home'" :published-parameters="$publishedParameters ?? []" />
        @if ($navigation ?? [])
            @include('frontend.partials.header.navigation')
        @endif
    </x-site::container>
</header>
