@extends('layouts.app')

@section('contenu')
    <h1>Modifier un adhérent</h1>

    <form class="carte" method="POST" action="/adherents/{{ $adherent->id }}">
        @csrf
        @method('PUT')

        <label for="nom">Nom</label>
        <input class="form-control mb-3" type="text" id="nom" name="nom" value="{{ $adherent->nom }}" required>

        <label for="prenom">Prénom</label>
        <input class="form-control mb-3" type="text" id="prenom" name="prenom" value="{{ $adherent->prenom }}" required>

        <label for="email">Email</label>
        <input class="form-control mb-3" type="email" id="email" name="email" value="{{ $adherent->email }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
