<?php

use App\Http\Controllers\BagController;
use App\Http\Controllers\GoogleAuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InquiryController;
use App\Http\Controllers\NurseryController;
use App\Http\Controllers\PlantController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/login', fn () => view('auth.login'))->middleware('guest')->name('login');
Route::get('/auth/google/redirect', [GoogleAuthController::class, 'redirect'])->name('auth.google.redirect');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'callback'])->name('auth.google.callback');

Route::middleware('auth')->group(function () {
    Route::get('/profile/complete', [ProfileController::class, 'edit'])->name('profile.complete');
    Route::post('/profile/complete', [ProfileController::class, 'update'])->name('profile.complete.store');
    Route::post('/logout', [GoogleAuthController::class, 'logout'])->name('logout');
});

Route::middleware(['auth', 'profile.complete'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/nurseries', [NurseryController::class, 'index'])->name('nurseries.index');
    Route::get('/nurseries/{nursery}', [NurseryController::class, 'show'])->name('nurseries.show');
    Route::get('/plants/{plant}', [PlantController::class, 'show'])->name('plants.show');

    Route::get('/bag', [BagController::class, 'index'])->name('bag.index');
    Route::post('/bag/items', [BagController::class, 'store'])->name('bag.items.store');
    Route::patch('/bag/items/{item}', [BagController::class, 'update'])->name('bag.items.update');
    Route::delete('/bag/items/{item}', [BagController::class, 'destroy'])->name('bag.items.destroy');
    Route::post('/bag/send', [BagController::class, 'send'])->name('bag.send');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'save'])->name('profile.update');

    Route::get('/inquiries', [InquiryController::class, 'index'])->name('inquiries.index');
    Route::post('/inquiries/{inquiry}/cancellation-request', [InquiryController::class, 'requestCancellation'])->whereNumber('inquiry')->name('inquiries.cancellation.store');
});
