@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Modifier une catégorie</h1>
    </div>

    <form class="formulaire" method="POST" action="/categories/{{ $categorie->id }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ $categorie->nom }}" required>
        </div>

        <div class="champ">
            <label for="duree_pret_jours">Durée de prêt (jours)</label>
            <input type="number" id="duree_pret_jours" name="duree_pret_jours" value="{{ $categorie->duree_pret_jours }}" min="1" max="90" required>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
