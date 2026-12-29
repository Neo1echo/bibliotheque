@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Ajouter un adhérent</h1>
    </div>
    <p class="aide">Le numéro d'adhérent est créé automatiquement.</p>

    <form class="formulaire" method="POST" action="/adherents">
        @csrf

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>

        <div class="champ">
            <label for="prenom">Prénom</label>
            <input type="text" id="prenom" name="prenom" value="{{ old('prenom') }}" required>
        </div>

        <div class="champ">
            <label for="email">Email (nécessaire pour se connecter)</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}">
        </div>

        <div class="champ">
            <label for="telephone">Téléphone</label>
            <input type="tel" id="telephone" name="telephone" value="{{ old('telephone') }}">
        </div>

        <div class="champ">
            <label for="adresse">Adresse</label>
            <input type="text" id="adresse" name="adresse" value="{{ old('adresse') }}">
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
