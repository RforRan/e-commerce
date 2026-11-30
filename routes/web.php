<?php

use App\Http\Controllers\Admin\AdminControllerChart;
use App\Http\Controllers\Admin\AdminControllerDashboard;
use App\Http\Controllers\Admin\AdminControllerData;
use App\Http\Controllers\Admin\AdminControllerOrder;
use App\Http\Controllers\Admin\AdminControllerProduct;
use App\Http\Controllers\Admin\AdminControllerProfile;
use App\Http\Controllers\Landing\CartController;
use App\Http\Controllers\Landing\CheckoutController;
use App\Http\Controllers\Landing\ContactController;
use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Landing\ProductController;
use App\Http\Controllers\Landing\ShopController;
use Illuminate\Support\Facades\Route;

// Landing Routes
Route::get('/', [HomeController::class, 'index'])->name('landing.index');
Route::get('/shop', [ShopController::class, 'index'])->name('landing.shop');
Route::get('/product', [ProductController::class, 'index'])->name('landing.product');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('landing.product.show');
Route::get('/cart', [CartController::class, 'index'])->name('landing.cart');
Route::get('/checkout', [CheckoutController::class, 'index'])->name('landing.checkout');
Route::get('/contact', [ContactController::class, 'index'])->name('landing.contact');

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminControllerDashboard::class, 'index'])->name('dashboard');

    Route::get('/product', [AdminControllerProduct::class, 'index'])->name('product');
    Route::get('/add-product', [AdminControllerProduct::class, 'create'])->name('add-product');
    Route::post('/product', [AdminControllerProduct::class, 'store'])->name('product.store');
    Route::get('/product/{product}/edit', [AdminControllerProduct::class, 'edit'])->name('product.edit');
    Route::put('/product/{product}', [AdminControllerProduct::class, 'update'])->name('product.update');
    Route::delete('/product/{product}', [AdminControllerProduct::class, 'destroy'])->name('product.destroy');

    Route::get('/order', [AdminControllerOrder::class, 'index'])->name('order');
    Route::get('/chart', [AdminControllerChart::class, 'index'])->name('chart');
    Route::get('/data', [AdminControllerData::class, 'index'])->name('data');
    Route::get('/profile', [AdminControllerProfile::class, 'index'])->name('profile');
});
