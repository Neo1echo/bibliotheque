@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Rapport des emprunts</h1>
    </div>

    <form class="filtres" method="GET" action="/rapports">
        <input type="date" name="du" value="{{ $du }}" aria-label="Du">
        <input type="date" name="au" value="{{ $au }}" aria-label="Au">
        <select name="categorie_id" aria-label="Catégorie">
            <option value="">Toutes les catégories</option>
            @foreach($categories as $categorie)
                <option value="{{ $categorie->id }}" @selected(request('categorie_id') == $categorie->id)>{{ $categorie->nom }}</option>
            @endforeach
        </select>
        <button class="bouton bouton-secondaire" type="submit">Afficher</button>
        <a class="bouton bouton-secondaire" href="/rapports/export?du={{ $du }}&au={{ $au }}&categorie_id={{ request('categorie_id') }}">Télécharger (CSV)</a>
    </form>

    <p>
        <strong>{{ $emprunts->count() }}</strong> emprunt(s) :
        {{ $emprunts->where('statut', 'en_cours')->count() }} en cours,
        {{ $emprunts->where('statut', 'rendu')->count() }} rendu(s),
        {{ $emprunts->where('statut', 'perdu')->count() }} perdu(s).
    </p>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Adhérent</th>
                    <th>Livre</th>
                    <th>Retour prévu</th>
                    <th>Statut</th>
                    <th>Retard</th>
                </tr>
            </thead>
            <tbody>
                @forelse($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->date_emprunt->format('d/m/Y') }}</td>
                    <td>{{ $emprunt->adherent->nomComplet() }}</td>
                    <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                    <td>{{ $emprunt->date_retour_prevue->format('d/m/Y') }}</td>
                    <td>@include('partials.statut', ['statut' => $emprunt->statut])</td>
                    <td>{{ $emprunt->joursRetard() }} jour(s)</td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="6">Aucun emprunt pour cette période.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
