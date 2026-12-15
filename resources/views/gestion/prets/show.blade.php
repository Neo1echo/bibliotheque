@extends('layouts.app')
@section('titre', 'Emprunt n° '.$emprunt->id)
@section('contenu')
<h1 class="h3 mb-3">Emprunt n° {{ $emprunt->id }} @include('partials.badge-statut', ['s' => $emprunt->statut])</h1>
<div class="card shadow-sm"><div class="card-body">
<dl class="row mb-0">
    <dt class="col-sm-4">Adhérent</dt><dd class="col-sm-8"><a href="{{ route('gestion.adherents.show', $emprunt->adherent) }}">{{ $emprunt->adherent->nomComplet() }}</a></dd>
    <dt class="col-sm-4">Ouvrage / exemplaire</dt><dd class="col-sm-8">{{ $emprunt->exemplaire->livre->titre }} · <code>{{ $emprunt->exemplaire->code_barre }}</code></dd>
    <dt class="col-sm-4">Type</dt><dd class="col-sm-8">{{ $emprunt->type === 'reservation' ? 'Prêt issu d’une réservation' : 'Prêt au guichet' }}</dd>
    <dt class="col-sm-4">Date d’emprunt</dt><dd class="col-sm-8">{{ $emprunt->date_emprunt->format('d/m/Y H:i') }} par {{ $emprunt->agentPret->nom }}</dd>
    <dt class="col-sm-4">Retour prévu</dt><dd class="col-sm-8">{{ $emprunt->date_retour_prevue->format('d/m/Y') }} ({{ $emprunt->nb_prolongations }} prolongation(s))</dd>
    <dt class="col-sm-4">Retour effectif</dt><dd class="col-sm-8">{{ $emprunt->date_retour_effective?->format('d/m/Y H:i') ?? '—' }} @if ($emprunt->agentRetour) par {{ $emprunt->agentRetour->nom }} @endif</dd>
    <dt class="col-sm-4">Sanctions</dt><dd class="col-sm-8">@forelse ($emprunt->sanctions as $s) @include('partials.badge-statut', ['s' => $s->type]) {{ $s->motif }} @empty — @endforelse</dd>
</dl>
</div></div>
@endsection
