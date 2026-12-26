@extends('layouts.app')

@section('titre', $reservation ?? 'Nouvelle réservation')
@section('contenu')
<h1 class="h3 mb-3">{{ $reservation ? 'Modifier la réservation' : 'Nouvelle réservation' }}</h1>

<form method="POST" action="{{ $reservation ? route('gestion.reservations.update', $reservation) : route('gestion.reservations.store') }}">
    @csrf
    @if ($reservation)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Adhérent</label>
        <select name="adherent_id" class="form-select" required>
            <option value="">-- Choisir un adhérent --</option>
            @foreach ($adherents as $a)
                <option value="{{ $a->id }}" {{ old('adherent_id', $reservation?->adherent_id) == $a->id ? 'selected' : '' }}>
                    {{ $a->nomComplet() }} ({{ $a->numero_adherent }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Livre</label>
        <select name="livre_id" class="form-select" required>
            <option value="">-- Choisir un livre --</option>
            @foreach ($livres as $l)
                <option value="{{ $l->id }}" {{ old('livre_id', $reservation?->livre_id) == $l->id ? 'selected' : '' }}>
                    {{ $l->titre }} ({{ $l->cote }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Date de réservation</label>
        <input type="datetime-local" name="date_reservation" class="form-control" value="{{ old('date_reservation', $reservation?->date_reservation?->format('Y-m-d\H:i')) }}" required>
    </div>

    <button class="btn btn-primary">{{ $reservation ? 'Modifier' : 'Ajouter' }}</button>
    <a href="{{ route('gestion.reservations.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
