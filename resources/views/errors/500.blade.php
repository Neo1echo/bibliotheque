@extends('layouts.app')
@section('titre', 'Erreur interne')
@section('contenu')
<div class="text-center py-5">
    <p class="display-3 fw-bold text-biblio">500</p>
    <h1 class="h3">Erreur interne</h1>
    <p class="text-muted">Une erreur est survenue. Réessayez plus tard.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l’accueil</a>
</div>
@endsection
