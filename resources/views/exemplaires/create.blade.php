@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Ajouter un exemplaire</h1>
    </div>

    <form class="formulaire" method="POST" action="/exemplaires">
        @csrf

        <div class="champ">
            <label for="livre_id">Livre</label>
            <select id="livre_id" name="livre_id" required>
                <option value="">-- Choisir un livre --</option>
                @foreach($livres as $livre)
                    <option value="{{ $livre->id }}" @selected(old('livre_id') == $livre->id)>{{ $livre->titre }}</option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="code_barre">Code-barres</label>
            <input type="text" id="code_barre" name="code_barre" value="{{ old('code_barre') }}" required>
        </div>

        <div class="champ">
            <label for="etat">État</label>
            <select id="etat" name="etat" required>
                <option value="neuf" @selected(old('etat', 'bon') === 'neuf')>Neuf</option>
                <option value="bon" @selected(old('etat', 'bon') === 'bon')>Bon</option>
                <option value="abime" @selected(old('etat', 'bon') === 'abime')>Abîmé</option>
            </select>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
