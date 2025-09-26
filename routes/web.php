<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Auth
Route::controller(AuthController::class)->group(function () {
    Route::get('/register', 'registerView')->name('register');
    Route::get('/login', 'loginView')->name('login');
    Route::post('/register', 'registerStore')->name('register.store');
    Route::post('/login', 'loginStore')->name('login.store');
    Route::post('/logout', 'logout')->name('logout');
    Route::get('/auth/google', 'redirectToGoogle')->name('google.login');
    Route::get('/auth/google/callback', 'handleGoogleCallback')->name('google.callback');
});

// Dashboard
Route::middleware(['auth'])->group(function () {
    Route::prefix('dashboard')->group(function () {
        // Home
        Route::get('/',  [HomeController::class, 'index'])->name('dashboard');

        // Category
        Route::controller(\App\Http\Controllers\CategoryController::class)->group(function () {
            Route::get('/categories', 'index')->name('category.index');
            Route::get('/categories/create', 'create')->name('category.create');
            Route::post('/categories', 'store')->name('category.store');
            Route::get('/categories/{id}/edit', 'edit')->name('category.edit');
            Route::put('/categories/{id}', 'update')->name('category.update');
            Route::delete('/categories/{id}', 'destroy')->name('category.destroy');
            Route::delete('/categories-mass-destroy', 'massDestroy')->name('category.massDestroy');
        });

        // Product
        Route::controller(ProductController::class)->group(function () {
            Route::get('/products', 'index')->name('product.index');
            Route::get('/products/create', 'create')->name('product.create');
            Route::post('/products', 'store')->name('product.store');
            Route::get('/products/{id}/edit', 'edit')->name('product.edit');
            Route::put('/products/{id}', 'update')->name('product.update');
            Route::delete('/products/{id}', 'destroy')->name('product.destroy');
            Route::delete('products-mass-destroy', 'massDestroy')->name('product.massDestroy');
            Route::post('/products/{id}/images', 'uploadImages')->name('product.imagesUpload');
            Route::delete('/products/images/{imageId}', 'destroyImage')->name('product.imageDelete');
        });

        // Order
        Route::controller(OrderController::class)->group(function () {
            Route::get('/orders', 'index')->name('order.index');
            Route::get('/orders/create', 'create')->name('order.create');
            Route::post('/orders', 'store')->name('order.store');
            Route::get('/orders/{id}/edit', 'edit')->name('order.edit');
            Route::put('/orders/{id}', 'update')->name('order.update');
            Route::get('/orders/{order}/detail', 'detail')->name('order.detail');
            Route::delete('/orders/{id}', 'destroy')->name('order.destroy');
            Route::delete('/orders-mass-destroy', 'massDestroy')->name('order.massDestroy');
        });

        // Report
        Route::controller(ReportController::class)->group(function () {
            Route::get('/reports', 'index')->name('report.index');
        });
    });
});

// Frontend Product Detail
Route::get('/products/product-detail/{slug}', [ProductController::class, 'show'])->name('product.detail');
