<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ApiController;

Route::get('/products', [ApiController::class, 'products']);
Route::get('/products/{id}', [ApiController::class, 'product']);
Route::post('/login', [ApiController::class, 'login']);
Route::post('/register', [ApiController::class, 'register']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiController::class, 'logout']);

    // User endpoints
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::put('/user', [ApiController::class, 'updateUser']);
    
    // Billing endpoints
    Route::get('/user/billing', [ApiController::class, 'getBilling']);
    Route::put('/user/billing', [ApiController::class, 'updateBilling']);
    
    // Orders
    Route::get('/user/orders', [ApiController::class, 'orders']);
    
    // Cart endpoints
    Route::get('/cart', [ApiController::class, 'getCart']);
    Route::post('/cart/add', [ApiController::class, 'addToCart']);
    Route::delete('/cart/{id}', [ApiController::class, 'removeFromCart']);
    
    // Checkout
    Route::post('/checkout', [ApiController::class, 'checkout']);
    
    // Admin
    Route::get('/admin/stats', [ApiController::class, 'stats']);
    Route::post('/admin/products', [ApiController::class, 'storeProduct']);
    Route::put('/admin/products/{id}', [ApiController::class, 'updateProduct']);
    Route::delete('/admin/products/{id}', [ApiController::class, 'deleteProduct']);
});
