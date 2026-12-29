@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Ajouter un livre</h1>
    </div>

    <form class="formulaire" method="POST" action="/livres">
        @csrf

        <div class="champ">
            <label for="cote">Cote (place sur le rayon)</label>
            <input type="text" id="cote" name="cote" value="{{ old('cote') }}" required>
        </div>

        <div class="champ">
            <label for="titre">Titre</label>
            <input type="text" id="titre" name="titre" value="{{ old('titre') }}" required>
        </div>

        <div class="champ">
            <label for="categorie_id">Catégorie</label>
            <select id="categorie_id" name="categorie_id" required>
                <option value="">-- Choisir une catégorie --</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}" @selected(old('categorie_id') == $categorie->id)>{{ $categorie->nom }}</option>
                @endforeach
            </select>
        </div>

        <fieldset class="champ">
            <legend>Auteurs (un ou plusieurs)</legend>
            <div class="cases">
                @foreach($auteurs as $auteur)
                    <label class="case">
                        <input type="checkbox" id="auteur{{ $auteur->id }}" name="auteurs[]" value="{{ $auteur->id }}" @checked(in_array($auteur->id, old('auteurs', [])))>
                        {{ $auteur->nom }}
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="champ">
            <label for="isbn">ISBN (10 ou 13 chiffres, sans tirets)</label>
            <input type="text" id="isbn" name="isbn" value="{{ old('isbn') }}" pattern="[0-9]{13}|[0-9]{9}[0-9X]" title="Écrivez 10 ou 13 chiffres, sans tirets.">
        </div>

        <div class="champ">
            <label for="editeur">Éditeur</label>
            <input type="text" id="editeur" name="editeur" value="{{ old('editeur') }}">
        </div>

        <div class="champ">
            <label for="annee">Année</label>
            <input type="number" id="annee" name="annee" value="{{ old('annee') }}">
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
