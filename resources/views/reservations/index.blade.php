@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Réservations</h1>
        <a class="bouton" href="/reservations/create">Ajouter</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Livre</th>
                    <th>Adhérent</th>
                    <th>Réservé le</th>
                    <th>Statut</th>
                    <th>Détail</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($actives as $reservation)
                <tr>
                    <td>{{ $reservation->livre->titre }}</td>
                    <td>{{ $reservation->adherent->nomComplet() }}</td>
                    <td>{{ $reservation->date_reservation->format('d/m/Y') }}</td>
                    <td>@include('partials.statut', ['statut' => $reservation->statut])</td>
                    <td>
                        @if($reservation->statut === 'notifiee')
                            {{ $reservation->exemplaire->code_barre }}, avant le {{ $reservation->date_limite_retrait->format('d/m/Y H:i') }}
                        @else
                            Place {{ $reservation->place() }} dans la file
                        @endif
                    </td>
                    <td>
                        <div class="actions">
                            @if($reservation->statut === 'en_attente' && $reservation->place() > 1)
                                <form method="POST" action="/reservations/{{ $reservation->id }}/monter">
                                    @csrf
                                    <button class="bouton bouton-secondaire bouton-petit" type="submit">Monter</button>
                                </form>
                            @endif
                            <form method="POST" action="/reservations/{{ $reservation->id }}/annuler" data-confirmation="Annuler cette réservation ?">
                                @csrf
                                <button class="bouton bouton-danger bouton-petit" type="submit">Annuler</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="6">Aucune réservation active.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <section class="section">
        <h2>Anciennes réservations</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Adhérent</th>
                        <th>Réservé le</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($anciennes as $reservation)
                    <tr>
                        <td>{{ $reservation->livre->titre }}</td>
                        <td>{{ $reservation->adherent->nomComplet() }}</td>
                        <td>{{ $reservation->date_reservation->format('d/m/Y') }}</td>
                        <td>@include('partials.statut', ['statut' => $reservation->statut])</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="4">Aucune ancienne réservation.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
