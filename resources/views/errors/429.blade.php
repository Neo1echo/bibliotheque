@extends('layouts.app')
@section('titre', 'Trop de tentatives')
@section('contenu')
<div class="text-center py-5">
    <p class="display-3 fw-bold text-biblio">429</p>
    <h1 class="h3">Trop de tentatives</h1>
    <p class="text-muted">Trop de tentatives de connexion. Patientez une minute avant de réessayer.</p>
    <a href="{{ url('/') }}" class="btn btn-primary">Retour à l’accueil</a>
</div>
@endsection
