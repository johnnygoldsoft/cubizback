@extends('layouts.app')

@section('content')
<h1>Inscription</h1>
<form action="{{ route('register') }}" method="POST">
    @csrf
    <label>Nom:</label>
    <input type="text" name="name" required><br>
    <label>Email:</label>
    <input type="email" name="email" required><br>
    <label>Mot de passe:</label>
    <input type="password" name="password" required><br>
    <label>Confirmer le mot de passe:</label>
    <input type="password" name="password_confirmation" required><br>
    <button type="submit">S’inscrire</button>
</form>
<a href="{{ route('login.form') }}">Déjà un compte ? Se connecter</a>
@endsection