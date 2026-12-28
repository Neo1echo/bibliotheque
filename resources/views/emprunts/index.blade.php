@extends('layouts.app')

@section('contenu')
    <h1>Liste des emprunts</h1>
    <a class="btn btn-primary mb-3" href="/emprunts/create">Ajouter</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Adhérent</th>
                <th>Exemplaire</th>
                <th>Date emprunt</th>
                <th>Date retour</th>
                <th>Action</th>
            </tr>
            @forelse($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->id }}</td>
                    <td>{{ $emprunt->adherent->nom ?? 'N/A' }}</td>
                    <td>{{ $emprunt->exemplaire->code ?? 'N/A' }}</td>
                    <td>{{ $emprunt->date_emprunt }}</td>
                    <td>{{ $emprunt->date_retour ?? '—' }}</td>
                    <td class="text-nowrap">
                        @if($emprunt->date_retour === null)
                            <form class="d-inline" method="POST" action="/emprunts/{{ $emprunt->id }}/retourner" onsubmit="return confirm('Confirmer le retour ?')">
                                @csrf
                                <button class="btn btn-success btn-sm" type="submit">Retourner</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">Aucun emprunt pour le moment.</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection
