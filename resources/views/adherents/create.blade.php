@extends('layouts.app')

@section('contenu')
    <h1>Ajouter un adhérent</h1>

    <form class="carte" method="POST" action="/adherents">
        @csrf

        <label for="nom">Nom</label>
        <input class="form-control mb-3" type="text" id="nom" name="nom" value="{{ old('nom') }}" required>

        <label for="prenom">Prénom</label>
        <input class="form-control mb-3" type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required>

        <label for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
