<?php

use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\LocaleController;
use App\Http\Controllers\Backend\MediaController;
use App\Http\Controllers\Backend\SettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('backend.')->middleware(['auth', 'can:access-admin', 'verified'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/language', LocaleController::class)->name('locale.update');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::get('/media/{media}/preview', [MediaController::class, 'preview'])->name('media.preview');
    Route::resource('media', MediaController::class)->parameters(['media' => 'media'])->only(['index', 'store', 'edit', 'update', 'destroy']);
});
