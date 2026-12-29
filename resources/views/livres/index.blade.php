@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Livres</h1>
        <div class="actions">
            <a class="bouton bouton-secondaire" href="/livres/export">Télécharger (Excel)</a>
            <a class="bouton" href="/livres/create">Ajouter un livre</a>
        </div>
    </div>

    <form class="filtres" method="GET" action="/livres">
        <label>Chercher
            <input type="search" id="recherche" name="q" value="{{ $mot }}" placeholder="Titre, auteur, ISBN">
        </label>
        <button class="bouton bouton-secondaire" type="submit">Chercher</button>
    </form>

    @include('partials.rayon')

    <div id="vue-liste">
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Cote</th>
                        <th>Titre</th>
                        <th>Auteurs</th>
                        <th>Catégorie</th>
                        <th>Disponibles</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($livres as $livre)
                    <tr data-cherchable="{{ $livre->titre }} {{ $livre->nomsAuteurs() }} {{ $livre->cote }} {{ $livre->isbn }} {{ $livre->categorie->nom }}" data-categorie="{{ $livre->categorie_id }}">
                        <td>{{ $livre->cote }}</td>
                        <td>{{ $livre->titre }}</td>
                        <td>{{ $livre->nomsAuteurs() }}</td>
                        <td>{{ $livre->categorie->nom }}</td>
                        <td>{{ $livre->nbDisponibles() }} sur {{ $livre->exemplaires->count() }}</td>
                        <td>
                            <div class="actions">
                                <a class="bouton bouton-secondaire bouton-petit" href="/livres/{{ $livre->id }}/edit">Modifier</a>
                                <form method="POST" action="/livres/{{ $livre->id }}" data-confirmation="Voulez-vous vraiment supprimer ?">
                                    @csrf
                                    @method('DELETE')
                                    <button class="bouton bouton-danger bouton-petit" type="submit">Supprimer</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="6">Aucun livre trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
