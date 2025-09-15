<?php

use App\Http\Controllers\API\ProviderController;
use App\Http\Controllers\API\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;


Route::get('/providers', [ProviderController::class, 'index']);
Route::get('/providers/{provider}', [ProviderController::class, 'show']);

// Produits par fournisseur
Route::get('/providers/{provider}/products', [ProductController::class, 'byProvider']);

// Tous les produits
Route::get('/products', [ProductController::class, 'index']);

// Détails d’un produit
Route::get('/products/{product}', [ProductController::class, 'show']);
