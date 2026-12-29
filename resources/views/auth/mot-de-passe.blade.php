@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Changer mon mot de passe</h1>
    </div>
    <p class="aide">Au moins 8 caractères, avec des lettres et des chiffres.</p>

    <form class="formulaire" method="POST" action="/mot-de-passe">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="actuel">Mot de passe actuel</label>
            <div class="mot-de-passe">
                <input type="password" id="actuel" name="actuel" required>
            </div>
        </div>

        <div class="champ">
            <label for="nouveau">Nouveau mot de passe</label>
            <div class="mot-de-passe">
                <input type="password" id="nouveau" name="nouveau" required>
            </div>
        </div>

        <div class="champ">
            <label for="nouveau_confirmation">Répéter le nouveau mot de passe</label>
            <div class="mot-de-passe">
                <input type="password" id="nouveau_confirmation" name="nouveau_confirmation" required>
            </div>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
