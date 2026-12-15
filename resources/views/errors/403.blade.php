@extends('layouts.app')
@section('titre', 'Accès refusé')
@section('contenu')
<div class="text-center py-5">
    <p class="display-3 fw-bold text-biblio">403</p>
    <h1 class="h3">Accès refusé</h1>
    <p class="text-muted">Vous n’avez pas les droits nécessaires pour accéder à cette page.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l’accueil</a>
</div>
@endsection
