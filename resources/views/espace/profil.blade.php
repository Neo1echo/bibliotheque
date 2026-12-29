@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Mon profil</h1>
    </div>
    <p class="aide">{{ $adherent->nomComplet() }}, {{ $adherent->numero_adherent }}, {{ $adherent->email }}</p>

    <form class="formulaire" method="POST" action="/espace/profil">
        @csrf
        @method('PUT')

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

    <a class="bouton bouton-secondaire" href="/mot-de-passe">Changer mon mot de passe</a>
@endsection
