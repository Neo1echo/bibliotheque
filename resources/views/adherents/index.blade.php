@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Liste des adhérents</h1>
        <a class="bouton" href="/adherents/create">Ajouter</a>
    </div>

    <form class="filtres" method="GET" action="/adherents">
        <label>Chercher
            <input type="search" id="recherche" name="q" value="{{ $mot }}" placeholder="Nom, email ou numéro">
        </label>
        <select name="statut" aria-label="Statut">
            <option value="">Tous les statuts</option>
            <option value="actif" @selected($statut === 'actif')>Actifs</option>
            <option value="desactive" @selected($statut === 'desactive')>Désactivés</option>
        </select>
        <button class="bouton bouton-secondaire" type="submit">Chercher</button>
    </form>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Numéro</th>
                    <th>Nom</th>
                    <th>Email</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($adherents as $adherent)
                <tr data-cherchable="{{ $adherent->numero_adherent }} {{ $adherent->nomComplet() }} {{ $adherent->email }}">
                    <td>{{ $adherent->numero_adherent }}</td>
                    <td>{{ $adherent->nomComplet() }}</td>
                    <td>{{ $adherent->email ?? '—' }}</td>
                    <td>@include('partials.statut', ['statut' => $adherent->statut])</td>
                    <td>
                        <div class="actions">
                            <a class="bouton bouton-secondaire bouton-petit" href="/adherents/{{ $adherent->id }}">Voir la fiche</a>
                            <form method="POST" action="/adherents/{{ $adherent->id }}" data-confirmation="Voulez-vous vraiment supprimer ?">
                                @csrf
                                @method('DELETE')
                                <button class="bouton bouton-danger bouton-petit" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="5">Aucun adhérent trouvé.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
