@extends('layouts.app')

@section('contenu')
    <h1>Modifier un auteur</h1>

    <form class="carte" method="POST" action="/auteurs/{{ $auteur->id }}">
        @csrf
        @method('PUT')

        <label for="nom">Nom</label>
        <input class="form-control mb-3" type="text" id="nom" name="nom" value="{{ $auteur->nom }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
