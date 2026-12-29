@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Bonjour {{ $adherent->prenom }}</h1>
    </div>

    @if($exclusion)
        <div class="message message-erreur"><span>{{ $adherent->motifBlocage() }} Motif : {{ $exclusion->motif }}.</span></div>
    @endif

    <section class="section">
        <h2>Mes emprunts</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>À rendre le</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emprunts as $emprunt)
                    <tr>
                        <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                        <td>
                            {{ $emprunt->date_retour_prevue->format('d/m/Y') }}
                            @if($emprunt->joursRetard() > 0)
                                <span class="statut statut-rouge">{{ $emprunt->joursRetard() }} j de retard</span>
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <form method="POST" action="/espace/emprunts/{{ $emprunt->id }}/prolonger">
                                    @csrf
                                    <button class="bouton bouton-secondaire bouton-petit" type="submit">Prolonger</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="3">Vous n'avez aucun emprunt.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Mes réservations</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Statut</th>
                        <th>Détail</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reservations as $reservation)
                    <tr>
                        <td>{{ $reservation->livre->titre }}</td>
                        <td>@include('partials.statut', ['statut' => $reservation->statut])</td>
                        <td>
                            @if($reservation->statut === 'notifiee')
                                À retirer avant le {{ $reservation->date_limite_retrait->format('d/m/Y à H:i') }}
                            @else
                                Place {{ $reservation->place() }} dans la file
                            @endif
                        </td>
                        <td>
                            <div class="actions">
                                <form method="POST" action="/espace/reservations/{{ $reservation->id }}/annuler" data-confirmation="Annuler cette réservation ?">
                                    @csrf
                                    <button class="bouton bouton-danger bouton-petit" type="submit">Annuler</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="4">Vous n'avez aucune réservation.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
