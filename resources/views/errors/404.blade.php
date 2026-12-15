@extends('layouts.app')
@section('titre', 'Page introuvable')
@section('contenu')
<div class="text-center py-5">
    <p class="display-3 fw-bold text-biblio">404</p>
    <h1 class="h3">Page introuvable</h1>
    <p class="text-muted">La page demandée n’existe pas ou a été déplacée.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l’accueil</a>
</div>
@endsection
