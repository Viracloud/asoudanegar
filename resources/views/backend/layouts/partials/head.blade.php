<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title') | {{ __('common.brand') }}</title>
<link rel="stylesheet" href="{{ asset('assets/backend/css/bootstrap.min.css') }}">
<link rel="stylesheet" href="{{ asset('assets/backend/css/style.css') }}">
<link rel="stylesheet" href="{{ asset('assets/backend/css/admin.css') }}?v={{ filemtime(public_path('assets/backend/css/admin.css')) }}">
@stack('styles')
