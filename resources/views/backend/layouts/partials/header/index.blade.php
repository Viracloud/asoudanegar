<header class="topbar">
    <div class="backend-topbar-group d-flex align-items-center gap-2">
        <button type="button" class="topbar-btn sidebar-mobile-toggle" data-sidebar-open
            aria-label="{{ __('backend.open_navigation') }}" aria-controls="admin-sidebar" aria-expanded="false">
            <svg class="sidebar-icon" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
                <path d="M4 6h16M4 12h16M4 18h16" />
            </svg>
        </button>
    </div>

    <div class="backend-topbar-group d-flex align-items-center gap-2">
        <a href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}" class="btn-primary-custom">{{ __('backend.view_website') }}</a>
        @include('backend.layouts.partials.header.language-switcher')
        <details class="backend-account" data-account-menu>
            <summary class="user-dropdown-btn">{{ __('common.account') }}</summary>
            <div class="user-dropdown-menu">
                <a href="{{ route('profile.edit') }}">{{ __('common.profile') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="backend-signout">{{ __('common.logout') }}</button>
                </form>
            </div>
        </details>
    </div>
</header>
