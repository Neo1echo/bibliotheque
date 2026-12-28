@extends('layouts.app')

@section('contenu')
    <h1>Ajouter une catégorie</h1>

    <form class="carte" method="POST" action="/categories">
        @csrf

        <label for="nom">Nom</label>
        <input class="form-control mb-3" type="text" id="nom" name="nom" value="{{ old('nom') }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
