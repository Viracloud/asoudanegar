<?php

use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\LocaleController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('backend.')->middleware(['auth', 'can:access-admin', 'verified'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/language', LocaleController::class)->name('locale.update');
});
