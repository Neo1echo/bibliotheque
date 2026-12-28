@extends('layouts.app')

@section('contenu')
    <h1>Modifier une sanction</h1>

    <form class="carte" method="POST" action="/sanctions/{{ $sanction->id }}">
        @csrf
        @method('PUT')

        <label for="adherent_id">Adhérent</label>
        <select class="form-control mb-3" id="adherent_id" name="adherent_id" required>
            <option value="">-- Choisir --</option>
            @foreach($adherents as $adherent)
                <option value="{{ $adherent->id }}" {{ $sanction->adherent_id == $adherent->id ? 'selected' : '' }}>{{ $adherent->nom }} {{ $adherent->prenom }}</option>
            @endforeach
        </select>

        <label for="motif">Motif</label>
        <input class="form-control mb-3" type="text" id="motif" name="motif" value="{{ $sanction->motif }}" required>

        <label for="date_fin">Date de fin</label>
        <input class="form-control mb-3" type="date" id="date_fin" name="date_fin" value="{{ $sanction->date_fin }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
