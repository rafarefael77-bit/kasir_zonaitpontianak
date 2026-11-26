<?php

use App\Http\Controllers\ProductController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index']);
Route::post('/product', [ProductController::class, 'store'])->name('product.store');
Route::post('/cart/add/{id}', [TransactionController::class, 'addToCart'])->name('cart.add');
Route::post('/checkout', [TransactionController::class, 'checkout'])->name('checkout');
Route::get('/history', [TransactionController::class, 'history'])->name('transaction.history');
Route::get('/history', [\App\Http\Controllers\TransactionController::class, 'history'])->name('transaction.history');