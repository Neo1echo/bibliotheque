@extends('layouts.app')
@section('titre', 'Mes réservations')
@section('contenu')
<h1 class="h3 mb-3">Mes réservations</h1>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Ouvrage</th><th>Réservé le</th><th>Statut</th><th>Rang / date limite de retrait</th><th></th></tr></thead>
    <tbody>
    @forelse ($reservations as $r)
        <tr>
            <td>{{ $r->livre->titre }}</td>
            <td>{{ $r->date_reservation->format('d/m/Y') }}</td>
            <td>@include('partials.badge-statut', ['s' => $r->statut])</td>
            <td>
                @if ($r->statut === 'notifiee') à retirer avant le <strong>{{ $r->date_limite_retrait->format('d/m/Y H:i') }}</strong>
                @elseif ($r->statut === 'en_attente') rang {{ $r->positionDansFile() }}
                @else — @endif
            </td>
            <td class="text-end">
                @if ($r->estActive())
                <form method="POST" action="{{ route('espace.reservations.annuler', $r) }}" data-confirm="Annuler cette réservation ?">@csrf
                    <button class="btn btn-sm btn-outline-danger">Annuler</button></form>
                @endif
            </td>
        </tr>
    @empty <tr><td colspan="5" class="text-muted">Aucune réservation.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $reservations->links() }}
@endsection
