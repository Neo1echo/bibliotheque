
@extends('layouts.app')

@section('contenu')

    <h1>Modifier un paramètre</h1>

    <form class="carte" method="POST" action="/parametres/{{ $parametre->id }}">
        @csrf
        @method('PUT')

        <label for="nom">Nom</label>
        <input class="form-control mb-3"
               type="text"
               id="nom"
               name="nom"
               value="{{ $parametre->nom }}"
               required>

        <label for="valeur">Valeur</label>
        <input class="form-control mb-3"
               type="text"
               id="valeur"
               name="valeur"
               value="{{ $parametre->valeur }}"
               required>

        <button class="btn btn-primary" type="submit">
            Enregistrer
        </button>

    </form>

@endsection
