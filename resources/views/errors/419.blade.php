@extends('layouts.app')
@section('titre', 'Session expirée')
@section('contenu')
<div class="text-center py-5">
    <p class="display-3 fw-bold text-biblio">419</p>
    <h1 class="h3">Session expirée</h1>
    <p class="text-muted">Le formulaire a expiré ou son jeton de sécurité est invalide. Rechargez la page et recommencez.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l’accueil</a>
</div>
@endsection
