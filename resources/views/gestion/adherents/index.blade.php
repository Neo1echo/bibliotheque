@extends('layouts.app')
@section('titre', 'Adhérents')
@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 m-0">Adhérents</h1>
    <a href="{{ route('gestion.adherents.create') }}" class="btn btn-primary"><i class="bi bi-person-plus" aria-hidden="true"></i> Nouvel adhérent</a>
</div>
<form class="row g-2 mb-3" method="GET" role="search">
    <div class="col-md-5">
        <label class="visually-hidden" for="q">Rechercher</label>
        <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Nom, prénom, e-mail ou numéro">
    </div>
    <div class="col-6 col-md-2">
        <label class="visually-hidden" for="statut">Statut</label>
        <select class="form-select" id="statut" name="statut">
            <option value="">Tous les statuts</option>
            <option value="actif" @selected(request('statut') === 'actif')>Actifs</option>
            <option value="desactive" @selected(request('statut') === 'desactive')>Désactivés</option>
        </select>
    </div>
    <div class="col-6 col-md-3">
        <label class="visually-hidden" for="situation">Situation</label>
        <select class="form-select" id="situation" name="situation">
            <option value="">Toutes les situations</option>
            <option value="exclu" @selected(request('situation') === 'exclu')>Exclus</option>
            <option value="non_exclu" @selected(request('situation') === 'non_exclu')>Non exclus</option>
        </select>
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Filtrer</button></div>
</form>
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>N°</th><th>Nom</th><th class="d-none d-md-table-cell">E-mail</th><th>Emprunts</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    @forelse ($adherents as $a)
        <tr>
            <td><code>{{ $a->numero_adherent }}</code></td>
            <td>{{ $a->nom }} {{ $a->prenom }} @if ($a->estExclu())<span class="badge text-bg-danger">exclu</span>@endif</td>
            <td class="d-none d-md-table-cell">{{ $a->email ?? '—' }}</td>
            <td>{{ $a->emprunts_en_cours }}</td>
            <td>@include('partials.badge-statut', ['s' => $a->statut])</td>
            <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('gestion.adherents.show', $a) }}">Fiche</a></td>
        </tr>
    @empty
        <tr><td colspan="6" class="text-muted">Aucun adhérent trouvé.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $adherents->links() }}
@endsection
