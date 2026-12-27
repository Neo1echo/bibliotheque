@extends('layouts.app')

@section('titre', 'Ajouter un livre')
@section('contenu')
<h1>Nouveau livre</h1>

<form method="POST" action="/livres">
    @csrf

    <label class="form-label">Titre</label>
    <input type="text" name="titre" class="form-control mb-3" required>

    <label class="form-label">Auteur</label>
    <input type="text" name="auteur" class="form-control mb-3" required>

    <button class="btn btn-primary">Enregistrer</button>
    <a href="/livres" class="btn btn-outline-secondary">Annuler</a>
</form>
@endsection
