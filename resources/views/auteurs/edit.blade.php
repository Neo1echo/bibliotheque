@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Modifier un auteur</h1>
    </div>

    <form class="formulaire" method="POST" action="/auteurs/{{ $auteur->id }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="nom">Nom</label>
            <input type="text" id="nom" name="nom" value="{{ $auteur->nom }}" required>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
