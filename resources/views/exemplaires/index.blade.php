@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Liste des exemplaires</h1>
        <a class="bouton" href="/exemplaires/create">Ajouter</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Code-barres</th>
                    <th>Livre</th>
                    <th>État</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($exemplaires as $exemplaire)
                <tr>
                    <td>{{ $exemplaire->code_barre }}</td>
                    <td>{{ $exemplaire->livre->titre }}</td>
                    <td>{{ $exemplaire->etat === 'abime' ? 'Abîmé' : ucfirst($exemplaire->etat) }}</td>
                    <td>@include('partials.statut', ['statut' => $exemplaire->statut])</td>
                    <td>
                        <div class="actions">
                            <a class="bouton bouton-secondaire bouton-petit" href="/exemplaires/{{ $exemplaire->id }}/edit">Modifier</a>
                            <form method="POST" action="/exemplaires/{{ $exemplaire->id }}" data-confirmation="Voulez-vous vraiment supprimer ?">
                                @csrf
                                @method('DELETE')
                                <button class="bouton bouton-danger bouton-petit" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="5">Aucun exemplaire pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
