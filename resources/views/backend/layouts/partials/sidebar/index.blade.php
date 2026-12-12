<aside id="admin-sidebar" class="sidebar" aria-label="{{ __('backend.administration') }}">
    <div class="sidebar-header">
        <a class="sidebar-panel-brand" href="{{ route('backend.dashboard') }}"
            aria-label="{{ __('backend.management_panel') }}" title="{{ __('backend.management_panel') }}">
            @include('backend.layouts.partials.sidebar.icon', ['name' => 'dashboard'])
            <span class="sidebar-link-label">{{ __('backend.management_panel') }}</span>
        </a>
        <button type="button" class="sidebar-collapse-toggle" data-sidebar-collapse
            data-open-label="{{ __('backend.open_navigation') }}" data-close-label="{{ __('backend.close_navigation') }}"
            aria-label="{{ __('backend.close_navigation') }}" aria-controls="admin-sidebar" aria-expanded="true">
            <svg class="sidebar-icon sidebar-icon--open" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M4 4h16v16H4zM9 4v16m6-11 3 3-3 3" />
            </svg>
            <svg class="sidebar-icon sidebar-icon--close" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M4 4h16v16H4zM9 4v16m9-11-3 3 3 3" />
            </svg>
        </button>
        <button type="button" class="sidebar-close" data-sidebar-close aria-label="{{ __('backend.close_navigation') }}">
            <svg class="sidebar-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="m6 6 12 12M18 6 6 18" />
            </svg>
        </button>
    </div>

    <nav class="sidebar-nav ready" aria-label="{{ __('backend.administration') }}">
        @php($items = [
            ['route' => 'backend.dashboard', 'active' => 'backend.dashboard', 'label' => __('backend.dashboard'), 'icon' => 'dashboard'],
            ['route' => 'backend.settings.edit', 'active' => 'backend.settings.*', 'label' => __('cms.settings'), 'icon' => 'settings'],
            ['route' => 'backend.email-form.edit', 'active' => 'backend.email-form.*', 'label' => __('footer.email_form'), 'icon' => 'email-form'],
            ['route' => 'backend.media.index', 'active' => 'backend.media.*', 'label' => __('backend.gallery'), 'icon' => 'media'],
            ['route' => 'backend.menus.index', 'active' => 'backend.menus.*', 'label' => __('navigation.menus'), 'icon' => 'menus'],
            ['route' => 'backend.slides.index', 'active' => 'backend.slides.*', 'label' => __('hero.title'), 'icon' => 'slides'],
            ['route' => 'backend.about.edit', 'active' => 'backend.about.*', 'label' => __('about.title'), 'icon' => 'about'],
            ['route' => 'backend.business-areas.index', 'active' => 'backend.business-areas.*', 'label' => __('business-areas.title'), 'icon' => 'business-areas'],
            ['route' => 'backend.services.index', 'active' => 'backend.services.*', 'label' => __('services.title'), 'icon' => 'services'],
            ['route' => 'backend.products.index', 'active' => 'backend.products.*', 'label' => __('catalog.products'), 'icon' => 'products'],
            ['route' => 'backend.quality.index', 'active' => 'backend.quality.*', 'label' => __('quality.title'), 'icon' => 'quality'],
            ['route' => 'backend.product-categories.index', 'active' => 'backend.product-categories.*', 'label' => __('catalog.product-categories'), 'icon' => 'categories'],
        ])

        @foreach ($items as $item)
            <a href="{{ route($item['route']) }}"
                @class(['nav-link', 'active' => request()->routeIs($item['active'])])
                @if (request()->routeIs($item['active'])) aria-current="page" @endif
                aria-label="{{ $item['label'] }}" title="{{ $item['label'] }}">
                @include('backend.layouts.partials.sidebar.icon', ['name' => $item['icon']])
                <span class="sidebar-link-label">{{ $item['label'] }}</span>
            </a>
        @endforeach
        <a href="{{ route('backend.inquiries.index') }}" @class(['nav-link', 'active' => request()->routeIs('backend.inquiries.*')])
            @if (request()->routeIs('backend.inquiries.*')) aria-current="page" @endif
            aria-label="{{ __('contact.inbox') }}" title="{{ __('contact.inbox') }}">
            @include('backend.layouts.partials.sidebar.icon', ['name' => 'inquiries'])
            <span class="sidebar-link-label">{{ __('contact.inbox') }}</span>
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-link" aria-label="{{ __('common.profile') }}" title="{{ __('common.profile') }}">
            @include('backend.layouts.partials.sidebar.icon', ['name' => 'profile'])
            <span class="sidebar-link-label">{{ __('common.profile') }}</span>
        </a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link" aria-label="{{ __('common.logout') }}" title="{{ __('common.logout') }}">
                @include('backend.layouts.partials.sidebar.icon', ['name' => 'logout'])
                <span class="sidebar-link-label">{{ __('common.logout') }}</span>
            </button>
        </form>
    </nav>
</aside>
