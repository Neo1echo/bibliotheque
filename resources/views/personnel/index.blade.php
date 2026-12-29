@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Comptes du personnel</h1>
        <a class="bouton" href="/personnel/create">Ajouter</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Rôle</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($users as $user)
                <tr>
                    <td>{{ $user->nom }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->estAdministrateur() ? 'Administrateur' : 'Bibliothécaire' }}</td>
                    <td>@include('partials.statut', ['statut' => $user->actif ? 'actif' : 'desactive'])</td>
                    <td>
                        <div class="actions">
                            <form method="POST" action="/personnel/{{ $user->id }}/statut">
                                @csrf
                                <button class="bouton bouton-secondaire bouton-petit" type="submit">{{ $user->actif ? 'Désactiver' : 'Activer' }}</button>
                            </form>
                            <form method="POST" action="/personnel/{{ $user->id }}/mot-de-passe" data-confirmation="Remplacer le mot de passe de ce compte ?">
                                @csrf
                                <button class="bouton bouton-secondaire bouton-petit" type="submit">Nouveau mot de passe</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="5">Aucun compte.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
