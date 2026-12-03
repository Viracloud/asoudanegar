<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('frontend.home', ['locale' => config('locales.default')]))
    ->name('frontend.root');

Route::prefix('{locale}')->where(['locale' => implode('|', array_keys(config('locales.supported')))])->name('frontend.')
    ->group(function () {
        Route::view('/', 'frontend.home.index')->name('home');
    });
