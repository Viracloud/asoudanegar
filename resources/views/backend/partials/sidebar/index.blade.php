<aside id="admin-sidebar" class="sidebar" aria-labelledby="admin-brand">
    <div class="sidebar-header">
        <a class="backend-brand" href="{{ route('backend.dashboard') }}">
            <img src="{{ asset('assets/backend/images/asouda-negar-logo.png') }}" width="1718" height="1704" alt="">
            <span id="admin-brand" class="sidebar-brand">{{ __('Asouda Negar') }}</span>
        </a>
        <button type="button" class="sidebar-close" data-sidebar-close aria-label="{{ __('Close navigation') }}">{{ __('Close') }}</button>
    </div>

    <nav class="sidebar-nav ready" aria-label="{{ __('Administration') }}">
        <a href="{{ route('backend.dashboard') }}" @class(['nav-link', 'active' => request()->routeIs('backend.dashboard')])
            @if (request()->routeIs('backend.dashboard')) aria-current="page" @endif>
            {{ __('Dashboard') }}
        </a>
        <a href="{{ route('profile.edit') }}" class="nav-link">{{ __('Profile') }}</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="nav-link">{{ __('Log out') }}</button>
        </form>
    </nav>
</aside>
