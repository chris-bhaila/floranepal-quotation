<?php

use App\Http\Controllers\BagController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\NurseryController;
use App\Http\Controllers\PlantController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/nurseries', [NurseryController::class, 'index'])->name('nurseries.index');
Route::get('/nurseries/{nursery}', [NurseryController::class, 'show'])->name('nurseries.show');
Route::get('/plants/{plant}', [PlantController::class, 'show'])->name('plants.show');

Route::get('/bag', [BagController::class, 'index'])->name('bag.index');
Route::post('/bag/items', [BagController::class, 'store'])->name('bag.items.store');
Route::patch('/bag/items/{item}', [BagController::class, 'update'])->name('bag.items.update');
Route::delete('/bag/items/{item}', [BagController::class, 'destroy'])->name('bag.items.destroy');
