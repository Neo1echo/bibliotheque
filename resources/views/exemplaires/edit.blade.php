@extends('layouts.app')
@section('titre', 'Modifier l’exemplaire')
@section('contenu')
<h1 class="h3 mb-3">Modifier l’exemplaire</h1>
<form method="POST" action="{{ route('gestion.exemplaires.update', $exemplaire) }}">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label class="form-label">Livre</label>
        <select name="livre_id" class="form-select" required>
            <option value="">-- Choisir un livre --</option>
            @foreach ($livres as $livre)
                <option value="{{ $livre->id }}" {{ old('livre_id', $exemplaire->livre_id) == $livre->id ? 'selected' : '' }}>
                    {{ $livre->titre }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Code barre</label>
        <input type="text" name="code_barre" class="form-control" value="{{ old('code_barre', $exemplaire->code_barre) }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">État</label>
        <select name="etat" class="form-select" required>
            <option value="neuf" {{ old('etat', $exemplaire->etat) === 'neuf' ? 'selected' : '' }}>Neuf</option>
            <option value="bon" {{ old('etat', $exemplaire->etat) === 'bon' ? 'selected' : '' }}>Bon</option>
            <option value="abime" {{ old('etat', $exemplaire->etat) === 'abime' ? 'selected' : '' }}>Abîmé</option>
        </select>
    </div>
    <button class="btn btn-primary">Modifier</button>
    <a href="{{ route('gestion.exemplaires.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
