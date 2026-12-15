@extends('layouts.app')
@section('titre', $livre->titre)
@section('contenu')
<div class="card shadow-sm"><div class="card-body">
    <h1 class="h3">{{ $livre->titre }}</h1>
    <dl class="row mb-3">
        <dt class="col-sm-3">Auteurs</dt><dd class="col-sm-9">{{ $livre->auteurs->pluck('nom')->join(', ') }}</dd>
        <dt class="col-sm-3">Catégorie</dt><dd class="col-sm-9">{{ $livre->categorie->nom }} (prêt de {{ $livre->categorie->duree_pret_jours }} jours)</dd>
        <dt class="col-sm-3">Éditeur, année</dt><dd class="col-sm-9">{{ $livre->editeur ?? '—' }} {{ $livre->annee }}</dd>
        <dt class="col-sm-3">ISBN / cote</dt><dd class="col-sm-9">{{ $livre->isbn ?? '—' }} / {{ $livre->cote }}</dd>
        <dt class="col-sm-3">Disponibilité</dt><dd class="col-sm-9">{{ $livre->disponibles_count }} exemplaire(s) disponible(s) sur {{ $livre->exemplaires_count }} · {{ $file }} personne(s) en file d’attente</dd>
    </dl>
    @if ($maReservation)
        <div class="alert alert-info mb-0">
            @if ($maReservation->statut === 'notifiee')
                Un exemplaire vous attend au guichet jusqu’au {{ $maReservation->date_limite_retrait->format('d/m/Y à H:i') }}.
            @else
                Vous êtes dans la file d’attente, au rang {{ $maReservation->positionDansFile() }}.
            @endif
        </div>
    @elseif (! $peutReserver)
        <div class="alert alert-warning mb-0">La réservation n’est pas possible : votre compte est exclu ou désactivé (RM1, RM12).</div>
    @elseif ($livre->exemplaires_count === 0)
        <p class="text-muted mb-0">Aucun exemplaire de cet ouvrage n’est encore au catalogue.</p>
    @else
        <form method="POST" action="{{ route('espace.reserver', $livre) }}">@csrf
            <button class="btn btn-primary"><i class="bi bi-bookmark-plus" aria-hidden="true"></i> Réserver</button>
            <span class="small text-muted ms-2">{{ $livre->disponibles_count ? 'Un exemplaire sera mis de côté pour vous immédiatement.' : 'Vous serez inscrit dans la file et notifié dès qu’un exemplaire sera rendu.' }}</span>
        </form>
    @endif
</div></div>
<a href="{{ route('espace.catalogue') }}" class="d-inline-block mt-3">&larr; Retour au catalogue</a>
@endsection
