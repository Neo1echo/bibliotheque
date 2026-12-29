@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Modifier un paramètre</h1>
    </div>

    <form class="formulaire" method="POST" action="/parametres/{{ $parametre->cle }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="valeur">{{ $parametre->libelle() }}</label>
            <input type="number" id="valeur" name="valeur" value="{{ $parametre->valeur }}" required>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
