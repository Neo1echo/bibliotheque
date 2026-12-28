
@extends('layouts.app')

@section('contenu')

    <h1>Liste des paramètres</h1>

    <a class="btn btn-primary mb-3" href="/parametres/create">
        Ajouter un paramètre
    </a>

    <div class="table-responsive">
        <table class="table table-striped">

            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Valeur</th>
                <th>Action</th>
            </tr>

            @forelse($parametres as $parametre)
                <tr>
                    <td>{{ $parametre->id }}</td>
                    <td>{{ $parametre->nom }}</td>
                    <td>{{ $parametre->valeur }}</td>

                    <td class="text-nowrap">

                        <a class="btn btn-success btn-sm"
                           href="/parametres/{{ $parametre->id }}/edit">
                            Modifier
                        </a>

                        <form class="d-inline"
                              method="POST"
                              action="/parametres/{{ $parametre->id }}"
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
                    <td colspan="4">Aucun paramètre pour le moment.</td>
                </tr>
            @endforelse

        </table>
    </div>

@endsection
