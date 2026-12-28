@extends('layouts.app')

@section('contenu')
    <h1>Modifier une réservation</h1>

    <form class="carte" method="POST" action="/reservations/{{ $reservation->id }}">
        @csrf
        @method('PUT')

        <label for="adherent_id">Adhérent</label>
        <select class="form-control mb-3" id="adherent_id" name="adherent_id" required>
            <option value="">-- Choisir --</option>
            @foreach($adherents as $adherent)
                <option value="{{ $adherent->id }}" {{ $reservation->adherent_id == $adherent->id ? 'selected' : '' }}>{{ $adherent->nom }} {{ $adherent->prenom }}</option>
            @endforeach
        </select>

        <label for="livre_id">Livre</label>
        <select class="form-control mb-3" id="livre_id" name="livre_id" required>
            <option value="">-- Choisir --</option>
            @foreach($livres as $livre)
                <option value="{{ $livre->id }}" {{ $reservation->livre_id == $livre->id ? 'selected' : '' }}>{{ $livre->titre }}</option>
            @endforeach
        </select>

        <label for="date_reservation">Date de réservation</label>
        <input class="form-control mb-3" type="date" id="date_reservation" name="date_reservation" value="{{ $reservation->date_reservation }}" required>

        <button class="btn btn-primary" type="submit">Enregistrer</button>
    </form>
@endsection
