@extends('layouts.app')

@section('titre', $sanction ?? 'Nouvelle sanction')
@section('contenu')
<h1 class="h3 mb-3">{{ $sanction ? 'Modifier la sanction' : 'Nouvelle sanction' }}</h1>

<form method="POST" action="{{ $sanction ? route('gestion.sanctions.update', $sanction) : route('gestion.sanctions.store') }}">
    @csrf
    @if ($sanction)
        @method('PUT')
    @endif

    <div class="mb-3">
        <label class="form-label">Adhérent</label>
        <select name="adherent_id" class="form-select" required>
            <option value="">-- Choisir un adhérent --</option>
            @foreach ($adherents as $a)
                <option value="{{ $a->id }}" {{ old('adherent_id', $sanction?->adherent_id) == $a->id ? 'selected' : '' }}>
                    {{ $a->nomComplet() }} ({{ $a->numero_adherent }})
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Type</label>
        <select name="type" class="form-select" required>
            <option value="avertissement" {{ old('type', $sanction?->type) == 'avertissement' ? 'selected' : '' }}>Avertissement</option>
            <option value="exclusion" {{ old('type', $sanction?->type) == 'exclusion' ? 'selected' : '' }}>Exclusion</option>
        </select>
    </div>

    <div class="mb-3">
        <label class="form-label">Motif</label>
        <textarea name="motif" class="form-control" rows="3" required>{{ old('motif', $sanction?->motif) }}</textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Date de fin</label>
        <input type="date" name="date_fin" class="form-control" value="{{ old('date_fin', $sanction?->date_fin?->format('Y-m-d')) }}" required>
    </div>

    <button class="btn btn-primary">{{ $sanction ? 'Modifier' : 'Ajouter' }}</button>
    <a href="{{ route('gestion.sanctions.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
