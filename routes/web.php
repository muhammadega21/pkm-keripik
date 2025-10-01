<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\HomeController as DashboardHomeController;
use App\Http\Controllers\Dashboard\OrderController;
use App\Http\Controllers\Dashboard\ProductController;
use App\Http\Controllers\Dashboard\ProfileController;
use App\Http\Controllers\Dashboard\ReportController;
use App\Http\Controllers\Frontend\CheckoutController;
use App\Http\Controllers\Frontend\HomeController as FrontendHomeController;
use Illuminate\Support\Facades\Route;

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

// Frontend
Route::get('/', [FrontendHomeController::class, 'index'])->name('home');
Route::get('/products', [FrontendHomeController::class, 'products'])->name('products');
Route::get('/products/{slug}', [FrontendHomeController::class, 'productDetail'])->name('product.detail');

Route::middleware('auth')->group(function () {
    Route::post('/checkout', [CheckoutController::class, 'checkout'])->name('checkout');
    Route::post('/midtrans/callback', [CheckoutController::class, 'midtransCallback']);
    Route::get('/cart', [FrontendHomeController::class, 'cart'])->name('cart.index');
    Route::post('/cart/{id}', [FrontendHomeController::class, 'addToCart'])->name('cart.add');
    Route::delete('/cart/{id}', [FrontendHomeController::class, 'destroyCart'])->name('cart.destroy');
    Route::put('/cart/{id}/minus', [FrontendHomeController::class, 'updateCartMinus'])->name('cart.minus');
    Route::put('/cart/{id}/plus', [FrontendHomeController::class, 'updateCartPlus'])->name('cart.plus');
    Route::get('/order', [FrontendHomeController::class, 'order'])->name('fe_order.index');
    Route::get('/order/success/{code}', [CheckoutController::class, 'success'])->name('order.success');
});



// Dashboard
Route::middleware(['admin'])->group(function () {
    Route::prefix('dashboard')->group(function () {
        // Home
        Route::get('/',  [DashboardHomeController::class, 'index'])->name('dashboard');

        // Category
        Route::controller(CategoryController::class)->group(function () {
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

        // Profile
        Route::controller(ProfileController::class)->group(function () {
            Route::get('/profile', 'index')->name('be_profile.index');
            Route::put('/profile', 'update')->name('be_profile.update');
        });
    });
});
