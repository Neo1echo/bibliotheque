
@extends('layouts.app')

@section('contenu')

    <h1>Liste des livres</h1>

    <a class="btn btn-primary mb-3" href="/livres/create">
        Ajouter un livre
    </a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Titre</th>
                <th>Auteur</th>
                <th>Catégorie</th>
                <th>Action</th>
            </tr>

            @forelse($livres as $livre)
                <tr>
                    <td>{{ $livre->id }}</td>
                    <td>{{ $livre->titre }}</td>
                    <td>{{ $livre->auteur->nom }}</td>
                    <td>{{ $livre->categorie->nom }}</td>

                    <td class="text-nowrap">

                        <a class="btn btn-success btn-sm"
                           href="/livres/{{ $livre->id }}/edit">
                            Modifier
                        </a>

                        <form class="d-inline"
                              method="POST"
                              action="/livres/{{ $livre->id }}"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" type="submit">
                                Supprimer
                            </button>

                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun livre pour le moment.</td>
                </tr>
            @endforelse

        </table>
    </div>

@endsection
