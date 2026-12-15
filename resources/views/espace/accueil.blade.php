@extends('layouts.app')
@section('titre', 'Mon espace')
@section('contenu')
<h1 class="h3 mb-3">Bonjour {{ $adherent->prenom }}</h1>
@if ($exclusion)
    <div class="alert alert-danger" role="alert"><i class="bi bi-slash-circle" aria-hidden="true"></i>
        Vous êtes exclu {{ $exclusion->date_fin ? 'jusqu’au '.$exclusion->date_fin->format('d/m/Y') : 'jusqu’à la restitution de l’ouvrage en retard, puis pour la durée prévue' }} :
        vous ne pouvez ni emprunter, ni réserver, ni prolonger (RM12).</div>
@endif
<div class="row g-3">
    <div class="col-lg-7">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Mes emprunts en cours ({{ $emprunts->count() }})</h2>
            @forelse ($emprunts as $e)
                <div class="d-flex justify-content-between border-bottom py-2">
                    <span>{{ $e->exemplaire->livre->titre }}</span>
                    <span>retour le <strong>{{ $e->date_retour_prevue->format('d/m/Y') }}</strong>
                        @if ($e->estEnRetard())<span class="badge text-bg-danger">{{ $e->joursDeRetard() }} j de retard</span>@endif</span>
                </div>
            @empty <p class="text-muted mb-0">Aucun emprunt en cours.</p> @endforelse
            <a href="{{ route('espace.emprunts') }}" class="d-inline-block mt-2">Gérer mes emprunts</a>
        </div></div>
    </div>
    <div class="col-lg-5">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Mes réservations ({{ $reservations->count() }})</h2>
            @forelse ($reservations as $r)
                <div class="border-bottom py-2">{{ $r->livre->titre }}<br>
                    @if ($r->statut === 'notifiee')
                        <span class="badge text-bg-warning">disponible</span> <span class="small">à retirer avant le {{ $r->date_limite_retrait->format('d/m/Y H:i') }}</span>
                    @else
                        <span class="badge text-bg-secondary">en attente</span> <span class="small">rang {{ $r->positionDansFile() }}</span>
                    @endif
                </div>
            @empty <p class="text-muted mb-0">Aucune réservation active.</p> @endforelse
        </div></div>
        <div class="card shadow-sm mt-3"><div class="card-body">
            <h2 class="h6">Sanctions récentes et en cours</h2>
            @forelse ($sanctions as $s)
                <div class="border-bottom py-1">@include('partials.badge-statut', ['s' => $s->type]) {{ $s->motif }}
                    @if ($s->date_fin) · fin le {{ $s->date_fin->format('d/m/Y') }} @endif</div>
            @empty <p class="text-muted mb-0">Aucune.</p> @endforelse
        </div></div>
    </div>
</div>
@endsection
