@extends('layouts.app')

@section('titre', 'Ajouter un livre')
@section('contenu')
<h1>Nouveau livre</h1>

<form method="POST" action="/livres">
    @csrf

    <div class="mb-3">
        <label class="form-label">Cote</label>
        <input type="text" name="cote" class="form-control" value="{{ old('cote') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Titre</label>
        <input type="text" name="titre" class="form-control" value="{{ old('titre') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Editeur</label>
        <input type="text" name="editeur" class="form-control" value="{{ old('editeur') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Année</label>
        <input type="number" name="annee" class="form-control" value="{{ old('annee') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Catégorie</label>
        <select name="categorie_id" class="form-select">
            <option value="">-- Choisir une catégorie --</option>
            @foreach ($categories as $categorie)
                <option value="{{ $categorie->id }}" {{ old('categorie_id') == $categorie->id ? 'selected' : '' }}>
                    {{ $categorie->nom }}
                </option>
            @endforeach
        </select>
    </div>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="/livres" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
