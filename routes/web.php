<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;

Route::get('/', function () {
    return redirect()->route('products.index');
});

Route::get('/dashboard', function () {
    return redirect()->route('products.index');
})->middleware(['auth'])->name('dashboard');


Route::get('/products', [ProductController::class, 'index'])
    ->name('products.index');

Route::get('/categories', [CategoryController::class, 'index'])
    ->name('categories.index');


Route::middleware(['auth'])->group(function () {

    Route::resource('products', ProductController::class)
        ->except(['index']);

    Route::resource('categories', CategoryController::class)
        ->except(['index']);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';
