@extends('layouts.app')
@section('titre', 'Emprunt')
@section('contenu')
<h1 class="h3 mb-3">{{ $emprunt->exemplaire->livre->titre }}</h1>
<div class="card shadow-sm"><div class="card-body">
<dl class="row mb-0">
    <dt class="col-sm-4">Statut</dt><dd class="col-sm-8">@include('partials.badge-statut', ['s' => $emprunt->statut])</dd>
    <dt class="col-sm-4">Emprunté le</dt><dd class="col-sm-8">{{ $emprunt->date_emprunt->format('d/m/Y') }}</dd>
    <dt class="col-sm-4">Retour prévu</dt><dd class="col-sm-8">{{ $emprunt->date_retour_prevue->format('d/m/Y') }}</dd>
    <dt class="col-sm-4">Rendu le</dt><dd class="col-sm-8">{{ $emprunt->date_retour_effective?->format('d/m/Y') ?? '—' }}</dd>
    <dt class="col-sm-4">Prolongations</dt><dd class="col-sm-8">{{ $emprunt->nb_prolongations }}</dd>
</dl>
</div></div>
<a href="{{ route('espace.emprunts') }}" class="d-inline-block mt-3">&larr; Mes emprunts</a>
@endsection
