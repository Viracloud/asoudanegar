<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

require __DIR__.'/frontend.php';
require __DIR__.'/backend.php';

Route::get('/dashboard', function (Request $request) {
    $user = $request->user();

    if ($user->cannot('access-admin')) {
        return redirect()->route('frontend.home', ['locale' => config('locales.default')]);
    }

    return redirect()->route($user->hasVerifiedEmail() ? 'backend.dashboard' : 'verification.notice');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
