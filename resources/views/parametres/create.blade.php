
@extends('layouts.app')

@section('contenu')

    <h1>Ajouter un paramètre</h1>

    <form class="carte" method="POST" action="/parametres">
        @csrf

        <label for="nom">Nom</label>
        <input class="form-control mb-3"
               type="text"
               id="nom"
               name="nom"
               value="{{ old('nom') }}"
               required>

        <label for="valeur">Valeur</label>
        <input class="form-control mb-3"
               type="text"
               id="valeur"
               name="valeur"
               value="{{ old('valeur') }}"
               required>

        <button class="btn btn-primary" type="submit">
            Enregistrer
        </button>

    </form>

@endsection
