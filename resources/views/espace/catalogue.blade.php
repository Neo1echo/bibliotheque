@extends('layouts.app')
@section('titre', 'Catalogue')
@section('contenu')
<h1 class="h3 mb-3">Rechercher un ouvrage</h1>
@include('partials.recherche-catalogue', ['urlJson' => route('espace.catalogue.recherche')])
<div id="resultats-classiques" class="row g-3">
@forelse ($livres as $l)
    <div class="col-md-6 col-lg-4">
        <div class="card h-100 shadow-sm"><div class="card-body">
            <h2 class="h6 mb-1"><a href="{{ route('espace.livre', $l) }}" class="stretched-link text-decoration-none">{{ $l->titre }}</a></h2>
            <div class="small text-muted">{{ $l->auteurs->pluck('nom')->join(', ') }} · {{ $l->categorie->nom }}</div>
            <span class="badge mt-2 text-bg-{{ $l->disponibles_count ? 'success' : 'secondary' }}">
                {{ $l->disponibles_count ? $l->disponibles_count.' disponible(s)' : 'aucun exemplaire disponible' }}</span>
        </div></div>
    </div>
@empty <p class="text-muted">Aucun ouvrage trouvé.</p> @endforelse
</div>
<div class="mt-3">{{ $livres->links() }}</div>
@endsection
