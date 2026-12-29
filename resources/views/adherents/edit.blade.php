@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Modifier un adhérent</h1>
    </div>

    <form class="formulaire" method="POST" action="/adherents/{{ $adherent->id }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ $adherent->nom }}" required>
        </div>

        <div class="champ">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="{{ $adherent->prenom }}" required>
        </div>

        <div class="champ">
            <label for="email">Email (nécessaire pour se connecter)</label>
            <input type="email" id="email" name="email" value="{{ $adherent->email }}">
        </div>

        <div class="champ">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" value="{{ $adherent->telephone }}">
        </div>

        <div class="champ">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" value="{{ $adherent->adresse }}">
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
