@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Liste des catégories</h1>
        <a class="bouton" href="/categories/create">Ajouter</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Durée de prêt</th>
                    <th>Livres</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categories as $categorie)
                <tr>
                    <td>{{ $categorie->nom }}</td>
                    <td>{{ $categorie->duree_pret_jours }} jours</td>
                    <td>{{ $categorie->livres_count }}</td>
                    <td>
                        <div class="actions">
                            <a class="bouton bouton-secondaire bouton-petit" href="/categories/{{ $categorie->id }}/edit">Modifier</a>
                            <form method="POST" action="/categories/{{ $categorie->id }}" data-confirmation="Voulez-vous vraiment supprimer ?">
                                @csrf
                                @method('DELETE')
                                <button class="bouton bouton-danger bouton-petit" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="4">Aucune catégorie pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
