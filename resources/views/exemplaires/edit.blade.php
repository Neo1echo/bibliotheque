@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Modifier un exemplaire</h1>
    </div>
    <p class="aide">Livre : {{ $exemplaire->livre->titre }}</p>

    <form class="formulaire" method="POST" action="/exemplaires/{{ $exemplaire->id }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="code_barre">Code-barres</label>
            <input type="text" id="code_barre" name="code_barre" value="{{ $exemplaire->code_barre }}" required>
        </div>

        <div class="champ">
            <label for="etat">État</label>
            <select id="etat" name="etat" required>
                <option value="neuf" @selected($exemplaire->etat === 'neuf')>Neuf</option>
                <option value="bon" @selected($exemplaire->etat === 'bon')>Bon</option>
                <option value="abime" @selected($exemplaire->etat === 'abime')>Abîmé</option>
            </select>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
