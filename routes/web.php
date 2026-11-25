<?php

/*
|--------------------------------------------------------------------------
| Storefront & User Routes
|--------------------------------------------------------------------------
|
| Rotas de navegação da loja, consulta de produtos e acesso ao carrinho.
|
| Inclui rotas públicas e rotas protegidas por autenticação.
|
*/

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Cart\CartController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Home\HomeController;
use App\Http\Controllers\Products\ProductController;



Route::group(['prefix' => null], function (): void {
    /**
     * ------------------------------------------------------------------------
     * Home
     * ------------------------------------------------------------------------
     */
    Route::get('/', [HomeController::class, 'index'])
        ->name('home.index');

    /**
     * ------------------------------------------------------------------------
     * Products
     * ------------------------------------------------------------------------
     */
    Route::get('/products', [ProductController::class, 'index'])
        ->name('products.index');

    Route::get('/products/{slug}', [ProductController::class, 'show'])
        ->name('products.show');

    /**
     * ------------------------------------------------------------------------
     * Cart (Public Group)
     * ------------------------------------------------------------------------
     */
    Route::get('/cart', [CartController::class, 'index'])->name('');


    /**
     * ------------------------------------------------------------------------
     * Auth (Public Group)
     * ------------------------------------------------------------------------
     */
    Route::get('/sig-up', [AuthController::class, 'index'])->name('login.index');
    Route::get('/register', [AuthController::class, 'register'])->name('register.index');
});



/**
 * ------------------------------------------------------------------------
 * Authenticated Routes
 * ------------------------------------------------------------------------
 *
 * Rotas que exigem utilizador autenticado.
 */
Route::group(['middleware' => ['auth']], function (): void {
    /**
     * ------------------------------------------------------------------------
     * Cart
     * ------------------------------------------------------------------------
     */
    Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
});

/*
|--------------------------------------------------------------------------
| Route Files
|--------------------------------------------------------------------------
|
| Carregamento dos ficheiros adicionais de rotas administrativas e
| configurações.
|
*/

require __DIR__.'/admin.php';

require __DIR__.'/settings.php';