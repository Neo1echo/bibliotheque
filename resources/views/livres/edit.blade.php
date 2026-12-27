@extends('layouts.app')

@section('titre', 'Modifier le livre')
@section('contenu')
<h1>Modifier le livre</h1>

<form method="POST" action="/livres/{{ $livre->id }}/modifier">
    @csrf

    <label class="form-label">Titre</label>
    <input type="text" name="titre" class="form-control mb-3" value="{{ old('titre', $livre->titre) }}" required>

    <label class="form-label">Auteur</label>
    <input type="text" name="auteur" class="form-control mb-3" value="{{ old('auteur', $livre->auteur) }}" required>

    <button class="btn btn-primary">Modifier</button>
    <a href="/livres" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
