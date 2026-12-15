@extends('layouts.app')
@section('titre', 'Auteurs')
@section('contenu')
<h1 class="h3 mb-3">Auteurs</h1>
<form method="POST" action="{{ route('gestion.auteurs.store') }}" class="row g-2 mb-3" novalidate data-valider>
    @csrf
    <div class="col-md-8"><label class="visually-hidden" for="nom">Nom de l’auteur</label>
        <input id="nom" name="nom" class="form-control" placeholder="Nom de l’auteur" required maxlength="150"><div class="invalid-feedback">Le nom est obligatoire.</div></div>
    <div class="col-md-4"><button class="btn btn-primary w-100">Ajouter</button></div>
</form>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Nom</th><th>Ouvrages</th><th></th></tr></thead>
    <tbody>
    @foreach ($auteurs as $a)
        <tr>
            <td>
                <form method="POST" action="{{ route('gestion.auteurs.update', $a) }}" class="d-flex gap-1">@csrf @method('PUT')
                    <label class="visually-hidden" for="auteur-{{ $a->id }}">Nom</label>
                    <input id="auteur-{{ $a->id }}" name="nom" class="form-control form-control-sm" value="{{ $a->nom }}" required maxlength="150">
                    <button class="btn btn-sm btn-outline-secondary">Renommer</button>
                </form>
            </td>
            <td>{{ $a->livres_count }}</td>
            <td class="text-end">
                <form method="POST" action="{{ route('gestion.auteurs.destroy', $a) }}" data-confirm="Supprimer cet auteur ?">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger" @disabled($a->livres_count > 0)>Supprimer</button></form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>
</div>
{{ $auteurs->links() }}
@endsection
