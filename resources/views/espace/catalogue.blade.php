@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Catalogue</h1>
    </div>

    <form class="filtres" method="GET" action="/espace/catalogue">
        <label>Chercher
            <input type="search" id="recherche" name="q" value="{{ $mot }}" placeholder="Titre, auteur, catégorie">
        </label>
        <button class="bouton bouton-secondaire" type="submit">Chercher</button>
    </form>

    @include('partials.rayon')

    <div id="vue-liste">
        <div class="tableau">
            <table>
                <thead>
                    <tr>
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
                        <td>{{ $livre->titre }}</td>
                        <td>{{ $livre->nomsAuteurs() }}</td>
                        <td>{{ $livre->categorie->nom }}</td>
                        <td>{{ $livre->nbDisponibles() }} sur {{ $livre->exemplaires->count() }}</td>
                        <td>
                            <div class="actions">
                                <form method="POST" action="/espace/livres/{{ $livre->id }}/reserver">
                                    @csrf
                                    <button class="bouton bouton-secondaire bouton-petit" type="submit">Réserver</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="5">Aucun livre trouvé.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
