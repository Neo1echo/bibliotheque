@extends('layouts.app')

@section('contenu')
    <h1>Liste des exemplaires</h1>
    <a class="btn btn-primary mb-3" href="/exemplaires/create">Ajouter</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Code</th>
                <th>Livre</th>
                <th>Statut</th>
                <th>Action</th>
            </tr>
            @foreach($exemplaires as $exemplaire)
                <tr>
                    <td>{{ $exemplaire->id }}</td>
                    <td>{{ $exemplaire->code }}</td>
                    <td>{{ $exemplaire->livre->titre ?? 'N/A' }}</td>
                    <td>{{ $exemplaire->statut }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-success btn-sm" href="/exemplaires/{{ $exemplaire->id }}/edit">Modifier</a>
                        <form class="d-inline" method="POST" action="/exemplaires/{{ $exemplaire->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
