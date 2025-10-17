<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\TraderController;
use App\Http\Controllers\Api\CategoryApiController;
use App\Http\Controllers\Api\ProductApiController;
use App\Http\Controllers\Api\CartWishlistController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\QuoteController;



// ------------------------
// Auth Routes (Public)
// ------------------------
Route::prefix('auth')->group(function () {
    Route::post('/send-otp', [AuthController::class, 'sendOtp']);
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
    Route::post('/complete-signup', [AuthController::class, 'completeSignup']);
    Route::post('/login', [AuthController::class, 'login']);
});


// ------------------------
// Protected Routes (Requires Auth)
// ------------------------
Route::middleware('auth:api')->group(function () {

    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Trader Routes
    Route::prefix('traders')->group(function () {
        Route::post('/documents', [TraderController::class, 'uploadTraderDocs']);
    });

    // Categories
    Route::get('/categories', [CategoryApiController::class, 'index']);
    Route::get('/categories/{id}', [CategoryApiController::class, 'show']);

    // Products
    Route::get('/products', [ProductApiController::class, 'index']);
    Route::get('/products/{id}', [ProductApiController::class, 'show']);
    Route::get('/products/category/{category_id}', [ProductApiController::class, 'productsByCategory']);

    // Cart APIs
    Route::post('/cart/add', [CartWishlistController::class, 'addToCart']);
    Route::post('/cart/remove', [CartWishlistController::class, 'removeFromCart']);
    Route::get('/cart-list', [CartWishlistController::class, 'cartList']);

    // Wishlist APIs
    Route::post('/wishlist/add', [CartWishlistController::class, 'addToWishlist']);
    Route::post('/wishlist/remove', [CartWishlistController::class, 'removeFromWishlist']);
    Route::get('/wish-list', [CartWishlistController::class, 'wishlist']);


    // Orders Api 

    Route::post('/checkout', [OrderController::class, 'checkout']);
    Route::post('/payment-confirmation', [OrderController::class, 'paymentConfirmation']);
    Route::get('/order/{id}/status', [OrderController::class, 'orderStatus']);
    Route::get('/order/{id}', [OrderController::class, 'show']);
    Route::post('/quotes', [QuoteController::class, 'store']);

    
});
