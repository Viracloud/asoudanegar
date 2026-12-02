<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(strtok(app()->getLocale(), '_-'), ['fa', 'ps', 'ar'], true) ? 'rtl' : 'ltr' }}">
<head>
    @include('backend.partials.head')
</head>
<body>
    <a class="visually-hidden-focusable backend-skip" href="#main-content">{{ __('Skip to content') }}</a>
    <div class="admin-wrapper">
        @include('backend.partials.sidebar.index')
        <div class="sidebar-overlay" data-sidebar-overlay hidden></div>

        <div class="main-wrapper" data-admin-main>
            @include('backend.partials.header.index')
            <main id="main-content" class="content-area" tabindex="-1">
                @include('backend.partials.alerts')
                @yield('content')
            </main>
        </div>
    </div>

    @include('backend.partials.scripts')
</body>
</html>
