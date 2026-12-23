<?php

use App\Http\Controllers\Frontend\AboutImageController;
use App\Http\Controllers\Frontend\BrochureController;
use App\Http\Controllers\Frontend\BrandImageController;
use App\Http\Controllers\Frontend\HeroImageController;
use App\Http\Controllers\Frontend\BusinessAreaImageController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\Frontend\ContactController;
use App\Http\Controllers\Frontend\CatalogImageController;
use App\Http\Controllers\Frontend\ServiceImageController;
use App\Http\Controllers\Frontend\QualityImageController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('frontend.home', ['locale' => config('locales.default')]))
    ->name('frontend.root');

Route::prefix('{locale}')->where(['locale' => implode('|', array_keys(config('locales.supported')))])->name('frontend.')
    ->group(function () {
        Route::get('/', HomeController::class)->name('home');
        Route::get('/brochure', BrochureController::class)->name('brochure.download');
        Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
        Route::post('/contact', [ContactController::class, 'store'])->middleware('throttle:contact-inquiries')->name('contact.store');
        Route::post('/contact/email', [ContactController::class, 'storeEmail'])->middleware('throttle:contact-inquiries')->name('contact.email');
        Route::get('/business-areas', [HomeController::class, 'businessAreas'])->name('business-areas.index');
        Route::get('/business-areas/images/{media}', BusinessAreaImageController::class)->whereNumber('media')->name('business-areas.image');
        Route::get('/business-areas/{slug}', [HomeController::class, 'businessArea'])->name('business-areas.show');
        Route::get('/services', [HomeController::class, 'services'])->name('services.index');
        Route::get('/services/images/{media}', ServiceImageController::class)->whereNumber('media')->name('services.image');
        Route::get('/services/{slug}', [HomeController::class, 'service'])->name('services.show');
        Route::get('/quality/images/{media}', QualityImageController::class)->whereNumber('media')->name('quality.image');
        Route::get('/products', [HomeController::class, 'products'])->name('products.index');
        Route::get('/products/images/{media}', CatalogImageController::class)->whereNumber('media')->name('products.image');
        Route::get('/products/{slug}', [HomeController::class, 'product'])->name('products.show');
        Route::get('/about', [HomeController::class, 'about'])->name('about');
        Route::get('/about/images/{media}', AboutImageController::class)->whereNumber('media')->name('about.image');
        Route::get('/branding/{kind}', BrandImageController::class)->whereIn('kind', [
            'logo', 'logo-dark', 'favicon', 'page-cover',
            'business-areas-cover', 'services-cover', 'products-cover', 'contact-cover',
        ])->name('branding.image');
        Route::get('/hero/images/{media}', HeroImageController::class)->whereNumber('media')->name('hero.image');
    });
