@extends('layouts.app')
@section('titre', 'Exemplaires')
@section('contenu')
<h1 class="h3 mb-3">Exemplaires</h1>
<a href="{{ route('gestion.exemplaires.create') }}" class="btn btn-primary mb-3">Ajouter un exemplaire</a>
<div class="table-responsive">
<table class="table align-middle">
    <thead>
        <tr>
            <th>Code barre</th>
            <th>Livre</th>
            <th>État</th>
            <th>Statut</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody>
    @forelse ($exemplaires as $e)
        <tr>
            <td>{{ $e->code_barre }}</td>
            <td>{{ $e->livre?->titre }}</td>
            <td>{{ $e->etat }}</td>
            <td>@include('partials.badge-statut', ['s' => $e->statut])</td>
            <td>
                <a href="{{ route('gestion.exemplaires.edit', $e) }}" class="btn btn-sm btn-outline-primary">Modifier</a>
                <form method="POST" action="{{ route('gestion.exemplaires.destroy', $e) }}" class="d-inline" onsubmit="return confirm('Supprimer cet exemplaire ?')">@csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">Supprimer</button>
                </form>
            </td>
        </tr>
    @empty
        <tr><td colspan="5" class="text-muted">Aucun exemplaire.</td></tr>
    @endforelse
    </tbody>
</table>
</div>
{{ $exemplaires->links() }}
@endsection
