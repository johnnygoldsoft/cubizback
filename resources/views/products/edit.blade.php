@extends('layouts.app')

@section('content')
<h1>Modifier le produit {{ $product->name }}</h1>

<form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')
    <label>Nom:</label>
    <input type="text" name="name" value="{{ $product->name }}" required><br>
    <label>Description:</label>
    <textarea name="description">{{ $product->description }}</textarea><br>
    <label>Prix:</label>
    <input type="text" name="price" value="{{ $product->price }}" required><br>
    <label>Image:</label>
    @if($product->image)
    <img src="{{ asset('storage/' . $product->image) }}" width="100"><br>
    @endif
    <input type="file" name="image"><br>
    <button type="submit">Mettre à jour</button>
</form>
@endsection