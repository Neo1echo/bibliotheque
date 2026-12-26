@extends('layouts.app')
@section('titre', 'Nouvel exemplaire')
@section('contenu')
<h1 class="h3 mb-3">Nouvel exemplaire</h1>
<form method="POST" action="{{ route('gestion.exemplaires.store') }}">
    @csrf
    <div class="mb-3">
        <label class="form-label">Livre</label>
        <select name="livre_id" class="form-select" required>
            <option value="">-- Choisir un livre --</option>
            @foreach ($livres as $livre)
                <option value="{{ $livre->id }}">{{ $livre->titre }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label class="form-label">Code barre</label>
        <input type="text" name="code_barre" class="form-control" value="{{ old('code_barre') }}" required>
    </div>
    <div class="mb-3">
        <label class="form-label">État</label>
        <select name="etat" class="form-select" required>
            <option value="neuf" {{ old('etat') === 'neuf' ? 'selected' : '' }}>Neuf</option>
            <option value="bon" {{ old('etat') === 'bon' ? 'selected' : '' }}>Bon</option>
            <option value="abime" {{ old('etat') === 'abime' ? 'selected' : '' }}>Abîmé</option>
        </select>
    </div>
    <button class="btn btn-primary">Ajouter</button>
    <a href="{{ route('gestion.exemplaires.index') }}" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
