<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProfileController;


Route::get('/', function () {
    return view('index');
})->name('home');

Route::middleware(['check.login'])->group(function () {

    Route::get('/products', [ProductController::class, 'index'])->name('products');
    route::post('/products', [ProductController::class, 'store'])->name('products.store');
    route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update');
    route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    
    
    
});

require __DIR__.'/auth.php';
