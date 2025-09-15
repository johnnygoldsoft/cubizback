<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\ProviderController;
use Illuminate\Support\Facades\Route;



// Formulaire inscription
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// Formulaire login
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return redirect()->route('providers.index');
    });

    // Routes imbriquées pour les produits d’un fournisseur
    Route::get('/providers/{provider}/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/providers/{provider}/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/providers/{provider}/products', [ProductController::class, 'store'])->name('products.store');

    // Routes pour modification/suppression d’un produit
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::resource('providers', ProviderController::class)->except(['show']);
});
