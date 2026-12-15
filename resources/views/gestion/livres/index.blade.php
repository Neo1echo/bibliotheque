@extends('layouts.app')
@section('titre', 'Catalogue')
@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <h1 class="h3 m-0">Catalogue</h1>
    <a href="{{ route('gestion.livres.create') }}" class="btn btn-primary"><i class="bi bi-plus-lg" aria-hidden="true"></i> Nouvel ouvrage</a>
</div>
@include('partials.recherche-catalogue', ['urlJson' => route('gestion.livres.recherche')])
<div id="resultats-classiques">
<div class="table-responsive">
<table class="table table-hover align-middle">
    <thead><tr><th>Cote</th><th>Titre</th><th class="d-none d-md-table-cell">Auteurs</th><th class="d-none d-lg-table-cell">Catégorie</th><th>Disponibles</th><th></th></tr></thead>
    <tbody>
    @forelse ($livres as $l)
        <tr>
            <td><code>{{ $l->cote }}</code></td>
            <td>{{ $l->titre }}</td>
            <td class="d-none d-md-table-cell">{{ $l->auteurs->pluck('nom')->join(', ') }}</td>
            <td class="d-none d-lg-table-cell">{{ $l->categorie->nom }}</td>
            <td><span class="badge text-bg-{{ $l->disponibles_count ? 'success' : 'secondary' }}">{{ $l->disponibles_count }} / {{ $l->exemplaires_count }}</span></td>
            <td class="text-end"><a class="btn btn-sm btn-outline-secondary" href="{{ route('gestion.livres.show', $l) }}">Fiche</a></td>
        </tr>
    @empty <tr><td colspan="6" class="text-muted">Aucun ouvrage trouvé.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $livres->links() }}
</div>
@endsection
