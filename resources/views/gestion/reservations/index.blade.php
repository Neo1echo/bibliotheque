@extends('layouts.app')
@section('titre', 'Réservations')
@section('contenu')
<h1 class="h3 mb-3">Files de réservations</h1>
<a href="{{ route('gestion.reservations.create') }}" class="btn btn-primary mb-3">Ajouter une réservation</a>
@forelse ($livres as $livre)
<div class="card shadow-sm mb-3"><div class="card-body">
    <h2 class="h6"><a href="{{ route('gestion.livres.show', $livre) }}">{{ $livre->titre }}</a> <span class="text-muted small">cote {{ $livre->cote }}</span></h2>
    <div class="table-responsive">
    <table class="table table-sm align-middle mb-0">
        <thead><tr><th>Rang</th><th>Adhérent</th><th>Réservé le</th><th>Statut</th><th>Exemplaire / limite</th><th class="text-end">Actions</th></tr></thead>
        <tbody>
        @foreach ($livre->reservations as $r)
        <tr>
            <td>{{ $r->statut === 'en_attente' ? $r->positionDansFile() : '—' }}</td>
            <td>{{ $r->adherent->nomComplet() }}</td>
            <td>{{ $r->date_reservation->format('d/m/Y H:i') }}</td>
            <td>@include('partials.badge-statut', ['s' => $r->statut])</td>
            <td>@if ($r->exemplaire)<code>{{ $r->exemplaire->code_barre }}</code> avant le {{ $r->date_limite_retrait->format('d/m H:i') }}@else — @endif</td>
            <td class="text-end text-nowrap">
                @if ($r->statut === 'notifiee')
                <form method="POST" action="{{ route('gestion.reservations.retrait', $r) }}" class="d-inline-flex gap-1 align-items-center">@csrf
                    <input class="form-check-input" type="checkbox" value="1" name="adherent_present" id="pr-{{ $r->id }}">
                    <label class="small me-1" for="pr-{{ $r->id }}">présent</label>
                    <button class="btn btn-sm btn-success">Confirmer le retrait</button>
                </form>
                @else
                <form method="POST" action="{{ route('gestion.reservations.deplacer', $r) }}" class="d-inline">@csrf<input type="hidden" name="sens" value="haut">
                    <button class="btn btn-sm btn-outline-secondary" title="Monter"><i class="bi bi-arrow-up" aria-hidden="true"></i><span class="visually-hidden">Monter</span></button></form>
                <form method="POST" action="{{ route('gestion.reservations.deplacer', $r) }}" class="d-inline">@csrf<input type="hidden" name="sens" value="bas">
                    <button class="btn btn-sm btn-outline-secondary" title="Descendre"><i class="bi bi-arrow-down" aria-hidden="true"></i><span class="visually-hidden">Descendre</span></button></form>
                @endif
                <form method="POST" action="{{ route('gestion.reservations.annuler', $r) }}" class="d-inline" data-confirm="Annuler cette réservation ?">@csrf
                    <button class="btn btn-sm btn-outline-danger">Annuler</button></form>
            </td>
        </tr>
        @endforeach
        </tbody>
    </table>
    </div>
</div></div>
@empty
    <p class="text-muted">Aucune réservation active.</p>
@endforelse
{{ $livres->links() }}
@endsection
