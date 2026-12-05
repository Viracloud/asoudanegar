<aside id="admin-sidebar" class="sidebar" aria-labelledby="admin-brand">
    <div class="sidebar-header">
        <a id="admin-brand" @class(['backend-brand', 'backend-brand--light' => ! $brandLogo['dark']]) href="{{ route('backend.dashboard') }}">
            <x-site::responsive-image :src="$brandLogo['src']" :width="$brandLogo['width']" :height="$brandLogo['height']" :alt="__('common.brand')" eager />
        </a>
        <button type="button" class="sidebar-close" data-sidebar-close aria-label="{{ __('backend.close_navigation') }}">{{ __('common.close') }}</button>
    </div>

    <nav class="sidebar-nav ready" aria-label="{{ __('backend.administration') }}">
        <a href="{{ route('backend.dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('backend.dashboard')])
            @if (request()->routeIs('backend.dashboard')) aria-current="page" @endif>
            {{ __('backend.dashboard') }}
        </a>
        @foreach (['settings.edit' => 'cms.settings', 'media.index' => 'cms.media', 'menus.index' => 'navigation.menus', 'slides.index' => 'hero.title', 'about.edit' => 'about.title', 'business-areas.index' => 'business-areas.title', 'services.index' => 'services.title', 'products.index' => 'catalog.products', 'quality.index' => 'quality.title', 'product-categories.index' => 'catalog.product-categories'] as $destination => $label)
            @php($module = str($destination)->before('.'))
            <a href="{{ route('backend.'.$destination) }}"
                @class(['nav-link', 'active' => request()->routeIs('backend.'.$module.'.*')])
                @if (request()->routeIs('backend.'.$module.'.*')) aria-current="page" @endif>
                {{ __($label) }}
            </a>
        @endforeach
        <a href="{{ route('backend.inquiries.index') }}" @class(['nav-link', 'active' => request()->routeIs('backend.inquiries.*')])
            @if (request()->routeIs('backend.inquiries.*')) aria-current="page" @endif>
            {{ __('contact.inbox') }}
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-link">{{ __('common.profile') }}</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link">{{ __('common.logout') }}</button>
        </form>
    </nav>
</aside>
