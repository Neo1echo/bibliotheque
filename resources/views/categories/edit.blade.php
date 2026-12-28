@extends('layouts.app')

@section('contenu')
    <h1>Modifier une catégorie</h1>

    <form class="carte" method="POST" action="/categories/{{ $categorie->id }}">
        @csrf
        @method('PUT')

        <label for="nom">Nom</label>
        <input class="form-control mb-3" type="text" id="nom" name="nom" value="{{ $categorie->nom }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
