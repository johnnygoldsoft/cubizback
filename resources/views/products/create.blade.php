@extends('layouts.app')

@section('content')
<h1>Ajouter un produit pour {{ $provider->name }} ...</h1>

<form action="{{ route('products.store', $provider->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    <label>Nom:</label>
    <input type="text" name="name" required><br>
    <label>Description:</label>
    <textarea name="description"></textarea><br>
    <label>Prix:</label>
    <input type="text" name="price" required><br>
    <label>Image:</label>
    <input type="file" name="image"><br>
    <button type="submit">Ajouter</button>
</form>
@endsection