@extends('layouts.app')
@section('titre', 'Mes emprunts')
@section('contenu')
<h1 class="h3 mb-3">Mes emprunts</h1>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Ouvrage</th><th>Emprunté le</th><th>Retour prévu</th><th>Prolongations</th><th></th></tr></thead>
    <tbody>
    @forelse ($enCours as $e)
        <tr>
            <td><a href="{{ route('espace.emprunt', $e) }}">{{ $e->exemplaire->livre->titre }}</a></td>
            <td>{{ $e->date_emprunt->format('d/m/Y') }}</td>
            <td>{{ $e->date_retour_prevue->format('d/m/Y') }} @if ($e->estEnRetard())<span class="badge text-bg-danger">{{ $e->joursDeRetard() }} j de retard</span>@endif</td>
            <td>{{ $e->nb_prolongations }} / {{ $maxProlongations }}</td>
            <td class="text-end">
                @if ($e->nb_prolongations < $maxProlongations && ! $e->estEnRetard())
                <form method="POST" action="{{ route('espace.prolonger', $e) }}">@csrf<button class="btn btn-sm btn-outline-primary">Prolonger</button></form>
                @endif
            </td>
        </tr>
    @empty <tr><td colspan="5" class="text-muted">Aucun emprunt en cours.</td></tr> @endforelse
    </tbody>
</table>
</div>
<p class="small text-muted">La prolongation est refusée si l’emprunt est en retard, si une réservation attend cet ouvrage ou si vous êtes exclu (RM6).</p>
<h2 class="h5 mt-4">Historique</h2>
<div class="table-responsive">
<table class="table table-sm">
    <thead><tr><th>Ouvrage</th><th>Emprunté le</th><th>Rendu le</th><th>Statut</th></tr></thead>
    <tbody>
    @forelse ($historique as $e)
        <tr><td>{{ $e->exemplaire->livre->titre }}</td><td>{{ $e->date_emprunt->format('d/m/Y') }}</td><td>{{ $e->date_retour_effective?->format('d/m/Y') ?? '—' }}</td><td>@include('partials.badge-statut', ['s' => $e->statut])</td></tr>
    @empty <tr><td colspan="4" class="text-muted">Aucun emprunt terminé.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $historique->links() }}
@endsection
