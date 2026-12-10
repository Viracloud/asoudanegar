<?php

namespace App\Providers;

use App\Models\Setting;
use App\Models\User;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Illuminate\View\View as ViewInstance;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Blade::anonymousComponentPath(resource_path('views/frontend/components'), 'site');

        View::composer(['layouts.guest', 'backend.layouts.partials.sidebar.index'], function (ViewInstance $view): void {
            $view->with('brandLogo', Setting::current()->brandLogo(
                app()->getLocale(),
                dark: $view->name() === 'backend.layouts.partials.sidebar.index',
            ));
        });

        Gate::define('access-admin', static fn (User $user): bool => $user->is_admin === true);
        RateLimiter::for('contact-inquiries', fn (Request $request) => Limit::perMinute(5)->by($request->ip()));
    }
}
