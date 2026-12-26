@extends('layouts.app')

@section('titre', 'Liste des livres')
@section('contenu')
<h1>Liste des livres</h1>
<a href="/livres/ajouter" class="btn btn-primary mb-3">Ajouter un livre</a>

<table class="table">
    <tr>
        <th>Cote</th>
        <th>Titre</th>
        <th>Editeur</th>
        <th>Année</th>
        <th>Catégorie</th>
        <th>Action</th>
    </tr>
    @foreach ($livres as $livre)
    <tr>
        <td>{{ $livre->cote }}</td>
        <td>{{ $livre->titre }}</td>
        <td>{{ $livre->editeur }}</td>
        <td>{{ $livre->annee }}</td>
        <td>{{ optional($livre->categorie)->nom }}</td>
        <td>
            <a href="/livres/{{ $livre->id }}/modifier" class="btn btn-sm btn-outline-secondary">Modifier</a>
            <form method="POST" action="/livres/{{ $livre->id }}/supprimer" class="d-inline">
                @csrf
                <button class="btn btn-sm btn-outline-danger">Supprimer</button>
            </form>
        </td>
    </tr>
    @endforeach
</table>
@endsection
