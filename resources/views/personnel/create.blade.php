@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Ajouter un compte</h1>
    </div>
    <p class="aide">Un mot de passe provisoire sera affiché une seule fois.</p>

    <form class="formulaire" method="POST" action="/personnel">
        @csrf

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>

        <div class="champ">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        </div>

        <div class="champ">
            <label for="role">Rôle</label>
            <select id="role" name="role" required>
                <option value="bibliothecaire" @selected(old('role') === 'bibliothecaire')>Bibliothécaire</option>
                <option value="administrateur" @selected(old('role') === 'administrateur')>Administrateur</option>
            </select>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
