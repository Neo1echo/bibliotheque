@extends('layouts.app')

@section('contenu')
    <h1>Liste des adhérents</h1>
    <a class="btn btn-primary mb-3" href="/adherents/create">Ajouter</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Nom</th>
                <th>Prénom</th>
                <th>Email</th>
                <th>Action</th>
            </tr>
            @forelse($adherents as $adherent)
                <tr>
                    <td>{{ $adherent->id }}</td>
                    <td>{{ $adherent->nom }}</td>
                    <td>{{ $adherent->prenom }}</td>
                    <td>{{ $adherent->email }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-success btn-sm" href="/adherents/{{ $adherent->id }}/edit">Modifier</a>
                        <form class="d-inline" method="POST" action="/adherents/{{ $adherent->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucun adhérent pour le moment.</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection
