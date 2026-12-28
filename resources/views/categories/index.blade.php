@extends('layouts.app')

@section('contenu')
    <h1>Liste des catégories</h1>
    <a class="btn btn-primary mb-3" href="/categories/create">Ajouter</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Action</th>
            </tr>
            @forelse($categories as $categorie)
                <tr>
                    <td>{{ $categorie->id }}</td>
                    <td>{{ $categorie->nom }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-success btn-sm" href="/categories/{{ $categorie->id }}/edit">Modifier</a>
                        <form class="d-inline" method="POST" action="/categories/{{ $categorie->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3">Aucune catégorie pour le moment.</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection
