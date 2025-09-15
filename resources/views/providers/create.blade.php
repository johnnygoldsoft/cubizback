@extends('layouts.app')

@section('content')
<h1>Ajouter un fournisseur</h1>

<form action="{{ route('providers.store') }}" method="POST">
    @csrf
    <label>Nom:</label>
    <input type="text" name="name" required><br>
    <label>Adresse:</label>
    <input type="text" name="address" required><br>
    <label>Latitude:</label>
    <input type="text" name="latitude" required><br>
    <label>Longitude:</label>
    <input type="text" name="longitude" required><br>
    <button type="submit">Ajouter</button>
</form>
@endsection