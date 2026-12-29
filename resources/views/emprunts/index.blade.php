@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Liste des emprunts</h1>
        <a class="bouton" href="/emprunts/create">Nouveau prêt</a>
    </div>

    <div class="choix">
        <a class="bouton bouton-secondaire bouton-petit" @if($filtre === 'en_cours') aria-current="true" @endif href="/emprunts">En cours</a>
        <a class="bouton bouton-secondaire bouton-petit" @if($filtre === 'retard') aria-current="true" @endif href="/emprunts?filtre=retard">En retard</a>
        <a class="bouton bouton-secondaire bouton-petit" @if($filtre === 'termines') aria-current="true" @endif href="/emprunts?filtre=termines">Terminés</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Exemplaire</th>
                    <th>Adhérent</th>
                    <th>Emprunté le</th>
                    <th>Retour prévu</th>
                    <th>Statut</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($emprunts as $emprunt)
                <tr>
                    <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                    <td>{{ $emprunt->exemplaire->code_barre }}</td>
                    <td>{{ $emprunt->adherent->nomComplet() }}</td>
                    <td>{{ $emprunt->date_emprunt->format('d/m/Y') }}</td>
                    <td>{{ $emprunt->date_retour_prevue->format('d/m/Y') }}</td>
                    <td>
                        @include('partials.statut', ['statut' => $emprunt->statut])
                        @if($emprunt->joursRetard() > 0)
                            <span class="statut statut-rouge">{{ $emprunt->joursRetard() }} j de retard</span>
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            @if($emprunt->statut === 'en_cours')
                                <form method="POST" action="/emprunts/{{ $emprunt->id }}/retourner" data-confirmation="L'adhérent est présent et rend le livre ?">
                                    @csrf
                                    <button class="bouton bouton-secondaire bouton-petit" type="submit">Retourner</button>
                                </form>
                                <form method="POST" action="/emprunts/{{ $emprunt->id }}/prolonger">
                                    @csrf
                                    <button class="bouton bouton-secondaire bouton-petit" type="submit">Prolonger</button>
                                </form>
                                <form method="POST" action="/emprunts/{{ $emprunt->id }}/perdu" data-confirmation="Déclarer ce livre perdu ? L'adhérent sera exclu.">
                                    @csrf
                                    <button class="bouton bouton-danger bouton-petit" type="submit">Perdu</button>
                                </form>
                            @else
                                Terminé le {{ $emprunt->date_retour_effective->format('d/m/Y') }}
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="7">Aucun emprunt.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
