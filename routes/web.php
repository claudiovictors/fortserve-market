<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home');
Route::view('/produto/{slug}', 'pages.product')->name('product.show');
Route::view('/carrinho', 'pages.cart')->name('cart');
Route::view('/produtos', 'pages.products');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::inertia('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
