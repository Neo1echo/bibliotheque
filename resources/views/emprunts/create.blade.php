@extends('layouts.app')

@section('contenu')
    <h1>Ajouter un emprunt</h1>

    <form class="carte" method="POST" action="/emprunts">
        @csrf

        <label for="adherent_id">Adhérent</label>
        <select class="form-control mb-3" id="adherent_id" name="adherent_id" required>
            <option value="">-- Choisir un adhérent --</option>
            @foreach($adherents as $adherent)
                <option value="{{ $adherent->id }}">{{ $adherent->nom }} {{ $adherent->prenom }}</option>
            @endforeach
        </select>

        <label for="exemplaire_id">Exemplaire</label>
        <select class="form-control mb-3" id="exemplaire_id" name="exemplaire_id" required>
            <option value="">-- Choisir un exemplaire --</option>
            @foreach($exemplaires as $exemplaire)
                <option value="{{ $exemplaire->id }}">{{ $exemplaire->code }}</option>
            @endforeach
        </select>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
