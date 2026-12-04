<header class="topbar">
    <div class="backend-topbar-group d-flex align-items-center gap-2">
        <button type="button" class="topbar-btn sidebar-toggle" data-sidebar-toggle aria-controls="admin-sidebar" aria-expanded="false">
            {{ __('common.menu') }}
        </button>
        <span class="topbar-label">{{ __('backend.administration') }}</span>
    </div>

    <div class="backend-topbar-group d-flex align-items-center gap-2">
        <a href="{{ route('frontend.home', ['locale' => app()->getLocale()]) }}" class="btn-primary-custom">{{ __('backend.view_website') }}</a>
        @include('backend.partials.header.language-switcher')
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
