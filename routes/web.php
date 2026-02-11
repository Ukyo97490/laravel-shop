<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\OrderController;

/*
|--------------------------------------------------------------------------
| Front-end Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [ShopController::class, 'index'])->name('shop.index');
Route::get('/categorie/{slug}', [ShopController::class, 'category'])->name('shop.category');
Route::get('/produit/{slug}', [ShopController::class, 'show'])->name('shop.product');
Route::get('/panier', [ShopController::class, 'cart'])->name('cart');
Route::post('/panier/ajouter/{product}', [ShopController::class, 'addToCart'])->name('cart.add');
Route::post('/panier/update', [ShopController::class, 'updateCart'])->name('cart.update');
Route::delete('/panier/retirer/{productId}', [ShopController::class, 'removeFromCart'])->name('cart.remove');
Route::get('/commander', [ShopController::class, 'checkout'])->name('checkout');

/*
|--------------------------------------------------------------------------
| Payment Routes
|--------------------------------------------------------------------------
*/

Route::post('/paiement/checkout', [PaymentController::class, 'createCheckoutSession'])->name('payment.checkout');
Route::get('/paiement/succes', [PaymentController::class, 'success'])->name('payment.success');
Route::get('/paiement/annule', [PaymentController::class, 'cancel'])->name('payment.cancel');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
    
    // Categories
    Route::resource('categories', CategoryController::class);
    
    // Products
    Route::resource('products', ProductController::class);
    Route::post('products/{product}/stock', [ProductController::class, 'updateStock'])->name('products.stock');
    
    // Orders
    Route::get('orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('orders/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::patch('orders/{order}/status', [OrderController::class, 'updateStatus'])->name('orders.status');
});
