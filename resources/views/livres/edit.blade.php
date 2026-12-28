@extends('layouts.app')

@section('contenu')

    <h1>Modifier un livre</h1>

    <form class="carte" method="POST" action="/livres/{{ $livre->id }}">
        @csrf
        @method('PUT')

        <label for="titre">Titre</label>
        <input class="form-control mb-3"
               type="text"
               id="titre"
               name="titre"
               value="{{ $livre->titre }}"
               required>

        <label for="auteur_id">Auteur</label>
        <select class="form-control mb-3" id="auteur_id" name="auteur_id" required>

            @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}"
                    {{ $livre->auteur_id == $auteur->id ? 'selected' : '' }}>
                    {{ $auteur->nom }}
                </option>
            @endforeach

        </select>

        <label for="categorie_id">Catégorie</label>
        <select class="form-control mb-3" id="categorie_id" name="categorie_id" required>

            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}"
                    {{ $livre->categorie_id == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach

        </select>

        <button class="btn btn-primary" type="submit">
            Enregistrer
        </button>

    </form>

@endsection