@extends('layouts.app')
@section('titre', 'Catégories')
@section('contenu')
<h1 class="h3 mb-3">Catégories et durées de prêt</h1>
<form method="POST" action="{{ route('gestion.categories.store') }}" class="row g-2 mb-3" novalidate data-valider>
    @csrf
    <div class="col-md-6"><label class="visually-hidden" for="nom">Nom</label>
        <input id="nom" name="nom" class="form-control" placeholder="Nom de la catégorie" required maxlength="100"><div class="invalid-feedback">Le nom est obligatoire.</div></div>
    <div class="col-md-3"><label class="visually-hidden" for="duree_pret_jours">Durée de prêt (jours)</label>
        <input id="duree_pret_jours" name="duree_pret_jours" type="number" class="form-control" value="14" min="1" max="90" required><div class="invalid-feedback">Entre 1 et 90 jours.</div></div>
    <div class="col-md-3"><button class="btn btn-primary w-100">Ajouter</button></div>
</form>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Catégorie et durée de prêt (RM3)</th><th>Ouvrages</th><th></th></tr></thead>
    <tbody>
    @foreach ($categories as $c)
        <tr>
            <td>
                <form method="POST" action="{{ route('gestion.categories.update', $c) }}" class="d-flex flex-wrap gap-1">@csrf @method('PUT')
                    <label class="visually-hidden" for="cat-{{ $c->id }}">Nom</label>
                    <input id="cat-{{ $c->id }}" name="nom" class="form-control form-control-sm w-auto" value="{{ $c->nom }}" required maxlength="100">
                    <label class="visually-hidden" for="duree-{{ $c->id }}">Durée</label>
                    <input id="duree-{{ $c->id }}" name="duree_pret_jours" type="number" class="form-control form-control-sm" style="width:6rem" value="{{ $c->duree_pret_jours }}" min="1" max="90" required>
                    <span class="align-self-center small">jours</span>
                    <button class="btn btn-sm btn-outline-secondary">Enregistrer</button>
                </form>
            </td>
            <td>{{ $c->livres_count }}</td>
            <td class="text-end">
                <form method="POST" action="{{ route('gestion.categories.destroy', $c) }}" data-confirm="Supprimer cette catégorie ?">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" @disabled($c->livres_count > 0)>Supprimer</button></form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
@endsection
