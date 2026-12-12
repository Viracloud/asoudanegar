<?php

use App\Http\Controllers\Backend\AboutCompanyController;
use App\Http\Controllers\Backend\BusinessAreaController;
use App\Http\Controllers\Backend\DashboardController;
use App\Http\Controllers\Backend\EmailFormController;
use App\Http\Controllers\Backend\HeroSlideController;
use App\Http\Controllers\Backend\InquiryController;
use App\Http\Controllers\Backend\LocaleController;
use App\Http\Controllers\Backend\MediaController;
use App\Http\Controllers\Backend\MenuController;
use App\Http\Controllers\Backend\MenuItemController;
use App\Http\Controllers\Backend\ProductCategoryController;
use App\Http\Controllers\Backend\ProductController;
use App\Http\Controllers\Backend\QualityController;
use App\Http\Controllers\Backend\SettingController;
use App\Http\Controllers\Backend\ServiceController;
use App\Models\Product;
use App\Models\Inquiry;
use App\Models\ProductCategory;
use App\Models\QualityCommitment;
use Illuminate\Support\Facades\Route;

Route::prefix('admin')->name('backend.')->middleware(['auth', 'can:access-admin', 'verified'])->group(function () {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/language', LocaleController::class)->name('locale.update');

    Route::get('/settings', [SettingController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingController::class, 'update'])->name('settings.update');

    Route::middleware('can:manage,'.Inquiry::class)->group(function () {
        Route::get('/email-form', [EmailFormController::class, 'edit'])->name('email-form.edit');
        Route::put('/email-form', [EmailFormController::class, 'update'])->name('email-form.update');
        Route::post('/inquiries/search', [InquiryController::class, 'search'])->name('inquiries.search');
        Route::resource('inquiries', InquiryController::class)->only(['index', 'show', 'update', 'destroy']);
    });

    Route::resource('menus', MenuController::class);
    Route::resource('menus.items', MenuItemController::class)->except(['index', 'show'])->scoped(['item' => 'id']);

    Route::put('/slides/playback', [HeroSlideController::class, 'playback'])->name('slides.playback');
    Route::resource('slides', HeroSlideController::class);

    Route::put('/business-areas/section', [BusinessAreaController::class, 'updateSection'])->name('business-areas.section');
    Route::resource('business-areas', BusinessAreaController::class);
    Route::put('/services/section', [ServiceController::class, 'updateSection'])->name('services.section');
    Route::resource('services', ServiceController::class);
    Route::middleware('can:manage,'.QualityCommitment::class)->group(function () {
        Route::put('/quality/section', [QualityController::class, 'updateSection'])->name('quality.section');
        Route::resource('quality', QualityController::class)->parameters(['quality' => 'item']);
    });
    Route::resource('products', ProductController::class)->middleware('can:manage,'.Product::class);
    Route::resource('product-categories', ProductCategoryController::class)
        ->middleware('can:manage,'.ProductCategory::class);
    Route::get('/about', [AboutCompanyController::class, 'edit'])->name('about.edit');
    Route::put('/about', [AboutCompanyController::class, 'update'])->name('about.update');
    Route::get('/about/preview', [AboutCompanyController::class, 'preview'])->name('about.preview');

    Route::get('/media/{media}/preview', [MediaController::class, 'preview'])->name('media.preview');
    Route::resource('media', MediaController::class)->parameters(['media' => 'media'])->only(['index', 'store', 'edit', 'update', 'destroy']);
});
