@extends('layouts.app')

@section('content')
<h1>Produits de {{ $provider->name }}</h1>
<a href="{{ route('products.create', $provider->id) }}">Ajouter un produit</a>
<table border="1" cellpadding="5">
    <tr>
        <th>Nom</th>
        <th>Description</th>
        <th>Prix</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->name }}</td>
        <td>{{ $product->description }}</td>
        <td>{{ $product->price }} Cfa</td>
        <td>
            @if($product->image)
            <img src="{{ asset('storage/' . $product->image) }}" width="100">
            @endif
        </td>
        <td>
            <a href="{{ route('products.edit', $product->id) }}">Modifier</a>
            <form action="{{ route('products.destroy', $product->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit" onclick="return confirm('Supprimer ce produit ?')">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection