@extends('layouts.app')

@section('contenu')

    <h1>Ajouter un livre</h1>

    <form class="carte" method="POST" action="/livres">
        @csrf

        <label for="titre">Titre</label>
        <input class="form-control mb-3"
               type="text"
               id="titre"
               name="titre"
               value="{{ old('titre') }}"
               required>

        <label for="auteur_id">Auteur</label>
        <select class="form-control mb-3" id="auteur_id" name="auteur_id" required>
            <option value="">Choisir un auteur</option>

            @foreach($auteurs as $auteur)
                <option value="{{ $auteur->id }}">
                    {{ $auteur->nom }}
                </option>
            @endforeach
        </select>

        <label for="categorie_id">Catégorie</label>
        <select class="form-control mb-3" id="categorie_id" name="categorie_id" required>
            <option value="">Choisir une catégorie</option>

            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}">
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>

        <button class="btn btn-primary" type="submit">
            Enregistrer
        </button>

    </form>

@endsection