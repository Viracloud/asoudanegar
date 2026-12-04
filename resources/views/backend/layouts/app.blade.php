<!DOCTYPE html>
<html lang="{{ config('locales.supported')[app()->getLocale()]['lang'] }}" dir="{{ config('locales.supported')[app()->getLocale()]['dir'] }}">
<head>
    @include('backend.partials.head')
</head>
<body>
    <a class="visually-hidden-focusable backend-skip" href="#main-content">{{ __('backend.skip_content') }}</a>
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
