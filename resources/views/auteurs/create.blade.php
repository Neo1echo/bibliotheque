@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Ajouter un auteur</h1>
    </div>

    <form class="formulaire" method="POST" action="/auteurs">
        @csrf

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
