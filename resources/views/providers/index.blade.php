@extends('layouts.app')

@section('content')
<h1>Fournisseurs</h1>
<a href="{{ route('providers.create') }}">Ajouter un fournisseur</a>
<table>
    <tr>
        <th>Nom</th>
        <th>Adresse</th>
        <th>Actions</th>
    </tr>
    @foreach($providers as $provider)
    <tr>
        <td>{{ $provider->name }}</td>
        <td>{{ $provider->address }}</td>
        <td>
            <a href="{{ route('providers.edit', $provider->id) }}">Modifier</a>
            <form action="{{ route('providers.destroy', $provider->id) }}" method="POST" style="display:inline">
                @csrf
                @method('DELETE')
                <button type="submit">Supprimer</button>
            </form>
            <a href="{{ route('products.index', $provider->id) }}">Produits</a>
        </td>
    </tr>
    @endforeach
</table>
@endsection