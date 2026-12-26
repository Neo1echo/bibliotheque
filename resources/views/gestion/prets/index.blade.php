@extends('layouts.app')
@section('titre', 'Prêts')
@section('contenu')
<h1 class="h3 mb-3">Prêts</h1>
<ul class="nav nav-tabs mb-3">
    @foreach (['en_cours' => 'En cours', 'retard' => 'En retard', 'historique' => 'Historique complet'] as $v => $lib)
        <li class="nav-item"><a class="nav-link {{ $vue === $v ? 'active' : '' }}" @if ($vue === $v) aria-current="page" @endif href="{{ route('gestion.prets.index', ['vue' => $v]) }}">{{ $lib }}</a></li>
    @endforeach
</ul>
<form class="row g-2 mb-3" method="GET" role="search">
    <input type="hidden" name="vue" value="{{ $vue }}">
    <div class="col-md-9"><label class="visually-hidden" for="q">Rechercher</label>
        <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Adhérent, numéro ou code à barres"></div>
    <div class="col-md-3"><button class="btn btn-outline-primary w-100">Rechercher</button></div>
</form>
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Adhérent</th><th>Ouvrage</th><th>Exemplaire</th><th>Emprunté</th><th>Retour prévu</th><th>Statut</th><th></th></tr></thead>
    <tbody>
    @forelse ($emprunts as $e)
        <tr>
            <td><a href="{{ route('gestion.adherents.show', $e->adherent) }}">{{ $e->adherent->nomComplet() }}</a></td>
            <td>{{ $e->exemplaire->livre->titre }}</td>
            <td><code>{{ $e->exemplaire->code_barre }}</code></td>
            <td>{{ $e->date_emprunt->format('d/m/Y') }} @if ($e->type === 'reservation')<span class="badge text-bg-info">réservation</span>@endif</td>
            <td>{{ $e->date_retour_prevue->format('d/m/Y') }} @if ($e->estEnRetard())<span class="badge text-bg-danger">{{ $e->joursDeRetard() }} j de retard</span>@endif</td>
            <td>@include('partials.badge-statut', ['s' => $e->statut])</td>
            <td class="text-end text-nowrap">
                @if ($e->statut === 'en_cours')
                    <form method="POST" action="{{ route('gestion.prets.prolonger', $e) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-primary">Prolonger</button></form>
                    <form method="POST" action="{{ route('gestion.prets.retourner', $e) }}" class="d-inline" onsubmit="return confirm('Confirmer le retour de cet exemplaire ?')">@csrf @method('PATCH')<button class="btn btn-sm btn-success">Retourner</button></form>
                    <a class="btn btn-sm btn-outline-success" href="{{ route('gestion.restitutions.index', ['q' => $e->exemplaire->code_barre]) }}">Restituer</a>
                @endif
                <a class="btn btn-sm btn-outline-secondary" href="{{ route('gestion.prets.show', $e) }}">Détail</a>
            </td>
        </tr>
    @empty <tr><td colspan="7" class="text-muted">Aucun prêt.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $emprunts->links() }}
@endsection
