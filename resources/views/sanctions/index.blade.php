@extends('layouts.app')

@section('contenu')
    <h1>Liste des sanctions</h1>
    <a class="btn btn-primary mb-3" href="/sanctions/create">Ajouter</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Adhérent</th>
                <th>Motif</th>
                <th>Date de fin</th>
                <th>Action</th>
            </tr>
            @forelse($sanctions as $sanction)
                <tr>
                    <td>{{ $sanction->id }}</td>
                    <td>{{ $sanction->adherent->nom }} {{ $sanction->adherent->prenom }}</td>
                    <td>{{ $sanction->motif }}</td>
                    <td>{{ $sanction->date_fin }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-success btn-sm" href="/sanctions/{{ $sanction->id }}/edit">Modifier</a>
                        <form class="d-inline" method="POST" action="/sanctions/{{ $sanction->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucune sanction pour le moment.</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection
