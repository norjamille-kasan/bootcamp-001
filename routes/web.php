<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/',function(){
    return Inertia::render('Welcome');
})->name('home');


Route::get('dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');


Route::middleware(['auth'])->group(function () {
   Route::get('/products', [ProductController::class,'index']);
    Route::get('/products/create',[ProductController::class,'create']);
    Route::post('/products',[ProductController::class,'store']);
    Route::get('/products/{id}', [ProductController::class,'show']);
    Route::get('/products/{product}/edit',[ProductController::class,'edit']);
    Route::put('/products/{product}',[ProductController::class,'update']);
});






require __DIR__.'/settings.php';
require __DIR__.'/auth.php';
