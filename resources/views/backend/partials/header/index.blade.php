<header class="topbar">
    <div class="d-flex align-items-center gap-2">
        <button type="button" class="topbar-btn sidebar-toggle" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="false">
            {{ __('Menu') }}
        </button>
        <span class="topbar-label">{{ __('Administration') }}</span>
    </div>

    <div class="d-flex align-items-center gap-2">
        <a href="{{ route('frontend.home') }}" class="btn-primary-custom">{{ __('View website') }}</a>
        <details class="backend-account" data-account-menu>
            <summary class="user-dropdown-btn">{{ __('Account') }}</summary>
            <div class="user-dropdown-menu">
                <a href="{{ route('profile.edit') }}">{{ __('Profile') }}</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="backend-signout">{{ __('Log out') }}</button>
                </form>
            </div>
        </details>
    </div>
</header>
