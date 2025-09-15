@extends('layouts.app')

@section('content')
<h1>Modifier le fournisseur</h1>

<form action="{{ route('providers.update', $provider->id) }}" method="POST">
    @csrf
    @method('PUT')
    <label>Nom:</label>
    <input type="text" name="name" value="{{ $provider->name }}" required><br>
    <label>Adresse:</label>
    <input type="text" name="address" value="{{ $provider->address }}" required><br>
    <label>Latitude:</label>
    <input type="text" name="latitude" value="{{ $provider->latitude }}" required><br>
    <label>Longitude:</label>
    <input type="text" name="longitude" value="{{ $provider->longitude }}" required><br>
    <button type="submit">Mettre à jour</button>
</form>
@endsection