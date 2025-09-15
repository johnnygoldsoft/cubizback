<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Provider;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    //
    // Lister les produits d’un fournisseur
    public function index(Provider $provider)
    {
        $products = $provider->products;
        return view('products.index', compact('products', 'provider'));
    }



    // Formulaire création produit
    public function create(Provider $provider)
    {
        return view('products.create', compact('provider'));
    }

    // Stocker produit
    public function store(Request $request, Provider $provider)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $path = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
        }

        $provider->products()->create([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $path,
        ]);

        return redirect()->route('products.index', $provider->id);
    }

    // Formulaire édition produit
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // Mettre à jour produit
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($product->image && Storage::disk('public')->exists($product->image)) {
                Storage::disk('public')->delete($product->image);
            }
            $product->image = $request->file('image')->store('products', 'public');
        }

        $product->update([
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'image' => $product->image,
        ]);

        return redirect()->route('products.index', $product->provider_id);
    }

    // Supprimer produit
    public function destroy(Product $product)
    {
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }

        $provider_id = $product->provider_id;
        $product->delete();

        return redirect()->route('products.index', $provider_id);
    }
}
