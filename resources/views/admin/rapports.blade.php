@extends('layouts.app')
@section('titre', 'Rapports')
@section('contenu')
<h1 class="h3 mb-3">Rapports</h1>
<form method="GET" class="row g-2 mb-3 align-items-end">
    <div class="col-sm-3"><label for="du" class="form-label small">Du</label><input id="du" name="du" type="date" class="form-control" value="{{ $du }}"></div>
    <div class="col-sm-3"><label for="au" class="form-label small">Au</label><input id="au" name="au" type="date" class="form-control" value="{{ $au }}"></div>
    <div class="col-sm-3"><label for="categorie_id" class="form-label small">Catégorie</label>
        <select id="categorie_id" name="categorie_id" class="form-select"><option value="">Toutes</option>
            @foreach ($categories as $c)<option value="{{ $c->id }}" @selected(request('categorie_id') == $c->id)>{{ $c->nom }}</option>@endforeach
        </select></div>
    <div class="col-sm-3 d-flex gap-2">
        <button class="btn btn-primary flex-fill">Afficher</button>
        <a class="btn btn-outline-success flex-fill" href="{{ route('admin.rapports.export', request()->only('du', 'au', 'categorie_id') + ['du' => $du, 'au' => $au]) }}"><i class="bi bi-filetype-csv" aria-hidden="true"></i> CSV</a>
    </div>
</form>
<div class="row g-2 mb-3">
    @foreach (['total' => 'Emprunts', 'rendus' => 'Rendus', 'en_cours' => 'En cours', 'retards' => 'Avec retard', 'perdus' => 'Perdus', 'reservation' => 'Issus d’une réservation'] as $k => $lib)
        <div class="col-6 col-md-2"><div class="card card-body py-2 text-center shadow-sm"><div class="small text-muted">{{ $lib }}</div><div class="fs-4 fw-bold">{{ $resume[$k] }}</div></div></div>
    @endforeach
</div>
<div class="table-responsive">
<table class="table table-sm table-striped align-middle">
    <thead><tr><th>Date</th><th>Adhérent</th><th>Titre</th><th>Catégorie</th><th>Retour prévu</th><th>Retour effectif</th><th>Statut</th></tr></thead>
    <tbody>
    @forelse ($emprunts as $e)
        <tr><td>{{ $e->date_emprunt->format('d/m/Y') }}</td><td>{{ $e->adherent->nomComplet() }}</td><td>{{ $e->exemplaire->livre->titre }}</td>
            <td>{{ $e->exemplaire->livre->categorie->nom }}</td><td>{{ $e->date_retour_prevue->format('d/m/Y') }}</td>
            <td>{{ $e->date_retour_effective?->format('d/m/Y') ?? '—' }}</td><td>@include('partials.badge-statut', ['s' => $e->statut])</td></tr>
    @empty <tr><td colspan="7" class="text-muted">Aucun emprunt sur la période.</td></tr> @endforelse
    </tbody>
</table>
</div>
<p class="small text-muted">Aperçu limité aux 200 premières lignes ; l’export CSV contient toutes les lignes.</p>
@endsection
