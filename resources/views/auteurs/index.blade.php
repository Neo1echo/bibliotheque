@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Liste des auteurs</h1>
        <a class="bouton" href="/auteurs/create">Ajouter</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Livres</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($auteurs as $auteur)
                <tr>
                    <td>{{ $auteur->nom }}</td>
                    <td>{{ $auteur->livres_count }}</td>
                    <td>
                        <div class="actions">
                            <a class="bouton bouton-secondaire bouton-petit" href="/auteurs/{{ $auteur->id }}/edit">Modifier</a>
                            <form method="POST" action="/auteurs/{{ $auteur->id }}" data-confirmation="Voulez-vous vraiment supprimer ?">
                                @csrf
                                @method('DELETE')
                                <button class="bouton bouton-danger bouton-petit" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="3">Aucun auteur pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
