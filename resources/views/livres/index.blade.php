@extends('layouts.app')

@section('titre', 'Liste des livres')
@section('contenu')
<h1>Liste des livres</h1>
<a href="/livres/ajouter" class="btn btn-primary mb-3">Ajouter un livre</a>

<table class="table">
    <tr>
        <th>Titre</th>
        <th>Auteur</th>
        <th>Action</th>
    </tr>
    @foreach ($livres as $livre)
    <tr>
        <td>{{ $livre->titre }}</td>
        <td>{{ $livre->auteur }}</td>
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
