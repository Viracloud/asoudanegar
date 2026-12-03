<?php

use App\Http\Controllers\Frontend\BrandImageController;
use App\Http\Controllers\Frontend\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('frontend.home', ['locale' => config('locales.default')]))
    ->name('frontend.root');

Route::prefix('{locale}')->where(['locale' => implode('|', array_keys(config('locales.supported')))])->name('frontend.')
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/branding/{kind}', BrandImageController::class)->whereIn('kind', ['logo', 'favicon'])->name('branding.image');
    });
