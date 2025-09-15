<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Provider;

class ProductController extends Controller
{
    // Liste des produits d’un fournisseur
    public function byProvider(Provider $provider)
    {
        $products = $provider->products->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'image_url' => $product->image ? asset('storage/' . $product->image) : null,
                'provider_id' => $product->provider_id,
            ];
        });

        return response()->json($products);
    }

    // Liste de tous les produits
    public function index()
    {
        $products = Product::with('provider')->get()->map(function ($product) {
            return [
                'id' => $product->id,
                'name' => $product->name,
                'description' => $product->description,
                'price' => $product->price,
                'image_url' => $product->image ? asset('storage/' . $product->image) : null,
                'provider_id' => $product->provider_id,
                'provider' => [
                    'id' => $product->provider->id,
                    'name' => $product->provider->name,
                    'address' => $product->provider->address,
                    'latitude' => $product->provider->latitude,
                    'longitude' => $product->provider->longitude,
                ]
            ];
        });

        return response()->json($products);
    }

    // Détails d’un produit
    public function show(Product $product)
    {
        return response()->json([
            'id' => $product->id,
            'name' => $product->name,
            'description' => $product->description,
            'price' => $product->price,
            'image_url' => $product->image ? asset('storage/' . $product->image) : null,
            'provider_id' => $product->provider_id,
        ]);
    }
}
