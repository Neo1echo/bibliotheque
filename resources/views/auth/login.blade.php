@extends('layouts.app')

@section('contenu')
    <h1>Connexion</h1>

    <form method="POST" action="/login">
        @csrf

        <label for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required>

        <label for="password">Mot de passe</label>
        <input class="form-control mb-3" type="password" id="password" name="password" required>

        <button class="btn btn-primary" type="submit">Se connecter</button>
    </form>
@endsection
