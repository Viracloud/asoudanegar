<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('locales.supported');
        $locale = $request->route('locale');

        if ($locale !== null) {
            abort_unless(is_string($locale) && isset($supported[$locale]), 404);
        } else {
            $preference = $request->session()->get('backend_locale');
            $locale = is_string($preference) && isset($supported[$preference])
                ? $preference
                : config('locales.backend_default');
        }

        app()->setLocale($locale);

        return $next($request);
    }
}
