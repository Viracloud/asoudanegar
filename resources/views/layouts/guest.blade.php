<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ in_array(strtok(app()->getLocale(), '_-'), ['fa', 'ps', 'ar'], true) ? 'rtl' : 'ltr' }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ $title ?? __('Account') }} | {{ __('Asouda Negar Trading Company') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-900 antialiased">
        <main class="flex min-h-screen items-center justify-center px-4 py-8">
            <div class="w-full max-w-md rounded-xl border border-slate-200 border-t-4 border-t-[#b78526] bg-white px-6 py-8 shadow-sm sm:px-8">
                <header class="mb-6 text-center">
                    <a href="{{ route('frontend.home') }}" class="inline-block rounded focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-[#023064]">
                        <img src="{{ asset('assets/backend/images/asouda-negar-logo.png') }}" width="1718" height="1704" class="mx-auto h-auto w-20" alt="{{ __('Asouda Negar Trading Company') }}">
                    </a>
                    <h1 class="mt-4 text-2xl font-semibold text-[#023064]">{{ $title ?? __('Account') }}</h1>
                </header>
                {{ $slot }}
            </div>
        </main>
    </body>
</html>
