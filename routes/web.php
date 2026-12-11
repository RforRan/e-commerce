<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminControllerChart;
use App\Http\Controllers\Admin\AdminControllerCustomer;
use App\Http\Controllers\Admin\AdminControllerDashboard;
use App\Http\Controllers\Admin\AdminControllerData;
use App\Http\Controllers\Admin\AdminControllerOrder;
use App\Http\Controllers\Admin\AdminControllerProduct;
use App\Http\Controllers\Admin\AdminControllerProfile;
use App\Http\Controllers\Landing\AuthController;
use App\Http\Controllers\Landing\CartController;
use App\Http\Controllers\Landing\CheckoutController;
use App\Http\Controllers\Landing\ContactController;
use App\Http\Controllers\Landing\HomeController;
use App\Http\Controllers\Landing\OrderController;
use App\Http\Controllers\Landing\OrderPaymentController;
use App\Http\Controllers\Landing\ProductController;
use App\Http\Controllers\Landing\ProfileController;
use App\Http\Controllers\Landing\ShopController;
use App\Http\Controllers\Landing\WishlistController;
use App\Http\Controllers\Webhook\MidtransWebhookController;
use Illuminate\Support\Facades\Route;

// Public Landing Routes
Route::get('/', [HomeController::class, 'index'])->name('landing.index');
Route::get('/shop', [ShopController::class, 'index'])->name('landing.shop');
Route::get('/product', [ProductController::class, 'index'])->name('landing.product');
Route::get('/product/{product:slug}', [ProductController::class, 'show'])->name('landing.product.show');
Route::get('/contact', [ContactController::class, 'index'])->name('landing.contact');

// Customer Auth Routes (Guard: web)
Route::middleware('guest:web')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('landing.login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('landing.login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('landing.register');
    Route::post('/register', [AuthController::class, 'register'])->name('landing.register.submit');
});

// Protected Customer Routes (Guard: web)
Route::middleware('auth:web')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('landing.logout');

    // My Account / Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('landing.profile');
    Route::put('/profile', [ProfileController::class, 'updateProfile'])->name('landing.profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('landing.profile.password');

    // Wishlist
    Route::get('/wishlist', [WishlistController::class, 'index'])->name('landing.wishlist');
    Route::post('/wishlist/{product}', [WishlistController::class, 'toggle'])->name('landing.wishlist.toggle');
    Route::delete('/wishlist/{wishlist}', [WishlistController::class, 'destroy'])->name('landing.wishlist.destroy');

    // Shopping Cart
    Route::get('/cart', [CartController::class, 'index'])->name('landing.cart');
    Route::post('/cart', [CartController::class, 'store'])->name('landing.cart.store');
    Route::patch('/cart', [CartController::class, 'update'])->name('landing.cart.update');
    Route::delete('/cart/{cartItem}', [CartController::class, 'destroy'])->name('landing.cart.destroy');

    // Checkout & Orders (Midtrans Snap Sandbox)
    Route::get('/checkout', [CheckoutController::class, 'index'])->name('landing.checkout');
    Route::post('/checkout', [CheckoutController::class, 'store'])->name('landing.checkout.store');
    Route::get('/orders', [OrderController::class, 'index'])->name('landing.orders.index');
    Route::get('/orders/{order}', [OrderController::class, 'show'])->name('landing.orders.show');
    Route::post('/orders/{order}/pay', [OrderPaymentController::class, 'pay'])->name('landing.orders.pay');
    Route::post('/orders/{order}/payment-sync', [OrderPaymentController::class, 'sync'])->name('landing.orders.payment-sync');
});

// External Payment Gateway Webhooks (CSRF-exempt in bootstrap/app.php)
Route::post('/webhooks/midtrans', [MidtransWebhookController::class, 'handle'])->name('webhooks.midtrans');

// Admin Routes (Guard: admin)
Route::prefix('admin')->name('admin.')->group(function () {
    Route::middleware('guest:admin')->group(function () {
        Route::get('/login', [AdminAuthController::class, 'showLogin'])->name('login');
        Route::post('/login', [AdminAuthController::class, 'login'])->middleware('throttle:5,1')->name('login.submit');
    });

    Route::middleware('auth:admin')->group(function () {
        Route::post('/logout', [AdminAuthController::class, 'logout'])->name('logout');

        Route::get('/', [AdminControllerDashboard::class, 'index'])->name('dashboard');

        Route::get('/product', [AdminControllerProduct::class, 'index'])->name('product');
        Route::get('/add-product', [AdminControllerProduct::class, 'create'])->name('add-product');
        Route::post('/product', [AdminControllerProduct::class, 'store'])->name('product.store');
        Route::get('/product/{product}/edit', [AdminControllerProduct::class, 'edit'])->name('product.edit');
        Route::put('/product/{product}', [AdminControllerProduct::class, 'update'])->name('product.update');
        Route::delete('/product/{product}', [AdminControllerProduct::class, 'destroy'])->name('product.destroy');

        Route::get('/order', [AdminControllerOrder::class, 'index'])->name('order');
        Route::get('/order/{order}', [AdminControllerOrder::class, 'show'])->name('order.show');
        Route::patch('/order/{order}/status', [AdminControllerOrder::class, 'updateStatus'])->name('order.update-status');
        Route::get('/customers', [AdminControllerCustomer::class, 'index'])->name('customers');
        Route::get('/customers/{user}', [AdminControllerCustomer::class, 'show'])->name('customers.show');
        Route::get('/chart', [AdminControllerChart::class, 'index'])->name('chart');
        Route::get('/data', [AdminControllerData::class, 'index'])->name('data');
        Route::get('/data/export', [AdminControllerData::class, 'export'])->name('data.export');
        Route::get('/profile', [AdminControllerProfile::class, 'index'])->name('profile');
    });
});

