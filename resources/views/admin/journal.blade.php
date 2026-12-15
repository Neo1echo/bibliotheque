@extends('layouts.app')
@section('titre', 'Journal d’activité')
@section('contenu')
<h1 class="h3 mb-1">Journal d’activité</h1>
<p class="text-muted small">Lecture seule : aucune ligne ne peut être modifiée ni supprimée depuis l’application (RM17).</p>
<form method="GET" class="row g-2 mb-3 align-items-end">
    <div class="col-sm-3"><label class="form-label small" for="user_id">Utilisateur (personnel)</label>
        <select id="user_id" name="user_id" class="form-select"><option value="">Tous</option>
            @foreach ($utilisateurs as $u)<option value="{{ $u->id }}" @selected(request('user_id') == $u->id)>{{ $u->nom }}</option>@endforeach</select></div>
    <div class="col-sm-3"><label class="form-label small" for="action">Action</label>
        <select id="action" name="action" class="form-select"><option value="">Toutes</option>
            @foreach ($actions as $a)<option value="{{ $a }}" @selected(request('action') === $a)>{{ $a }}</option>@endforeach</select></div>
    <div class="col-sm-2"><label class="form-label small" for="du">Du</label><input id="du" name="du" type="date" class="form-control" value="{{ request('du') }}"></div>
    <div class="col-sm-2"><label class="form-label small" for="au">Au</label><input id="au" name="au" type="date" class="form-control" value="{{ request('au') }}"></div>
    <div class="col-sm-2"><button class="btn btn-primary w-100">Filtrer</button></div>
</form>
<div class="table-responsive">
<table class="table table-sm align-middle">
    <thead><tr><th>Date</th><th>Auteur</th><th>Action</th><th>Élément</th><th>Détails</th><th>IP</th></tr></thead>
    <tbody>
    @forelse ($lignes as $l)
        <tr><td class="text-nowrap">{{ $l->created_at->format('d/m/Y H:i:s') }}</td><td>{{ $l->auteur() }}</td>
            <td><code>{{ $l->action }}</code></td><td>{{ $l->table_cible }}{{ $l->cible_id ? ' #'.$l->cible_id : '' }}</td>
            <td class="small">{{ $l->details }}</td><td class="small">{{ $l->adresse_ip }}</td></tr>
    @empty <tr><td colspan="6" class="text-muted">Aucune ligne.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $lignes->links() }}
@endsection
