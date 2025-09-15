@extends('layouts.app')

@section('content')
<h1>Connexion</h1>
<form action="{{ route('login') }}" method="POST">
    @csrf
    <label>Email:</label>
    <input type="email" name="email" required><br>
    <label>Mot de passe:</label>
    <input type="password" name="password" required><br>
    <button type="submit">Se connecter</button>
</form>
<a href="{{ route('register.form') }}">Pas encore de compte ? S’inscrire</a>
@endsection