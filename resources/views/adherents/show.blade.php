@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>{{ $adherent->nomComplet() }}</h1>
        <div class="actions">
            <a class="bouton bouton-secondaire bouton-petit" href="/adherents/{{ $adherent->id }}/edit">Modifier</a>
            <form method="POST" action="/adherents/{{ $adherent->id }}/mot-de-passe" data-confirmation="Remplacer le mot de passe de cet adhérent ?">
                @csrf
                <button class="bouton bouton-secondaire bouton-petit" type="submit">Nouveau mot de passe</button>
            </form>
            <form method="POST" action="/adherents/{{ $adherent->id }}/statut" data-confirmation="Changer le statut de cet adhérent ?">
                @csrf
                <button class="bouton bouton-danger bouton-petit" type="submit">{{ $adherent->statut === 'actif' ? 'Désactiver' : 'Activer' }}</button>
            </form>
        </div>
    </div>

    <dl class="fiche">
        <dt>Numéro</dt> <dd>{{ $adherent->numero_adherent }}</dd>
        <dt>Statut</dt> <dd>@include('partials.statut', ['statut' => $adherent->statut])</dd>
        <dt>Email</dt> <dd>{{ $adherent->email ?? '—' }}</dd>
        <dt>Téléphone</dt> <dd>{{ $adherent->telephone ?? '—' }}</dd>
        <dt>Adresse</dt> <dd>{{ $adherent->adresse ?? '—' }}</dd>
        <dt>Inscrit le</dt> <dd>{{ $adherent->date_adhesion->format('d/m/Y') }}</dd>
    </dl>

    <section class="section">
        <h2>Emprunts</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Emprunté le</th>
                        <th>Retour prévu</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adherent->emprunts as $emprunt)
                    <tr>
                        <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                        <td>{{ $emprunt->date_emprunt->format('d/m/Y') }}</td>
                        <td>{{ $emprunt->date_retour_prevue->format('d/m/Y') }}</td>
                        <td>@include('partials.statut', ['statut' => $emprunt->statut])</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="4">Aucun emprunt.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Réservations</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Réservé le</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adherent->reservations as $reservation)
                    <tr>
                        <td>{{ $reservation->livre->titre }}</td>
                        <td>{{ $reservation->date_reservation->format('d/m/Y') }}</td>
                        <td>@include('partials.statut', ['statut' => $reservation->statut])</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="3">Aucune réservation.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Sanctions</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Motif</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>Levée</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($adherent->sanctions as $sanction)
                    <tr>
                        <td>{{ ucfirst($sanction->type) }}</td>
                        <td>{{ $sanction->motif }}</td>
                        <td>{{ $sanction->date_debut->format('d/m/Y') }}</td>
                        <td>{{ $sanction->date_fin ? $sanction->date_fin->format('d/m/Y') : '—' }}</td>
                        <td>{{ $sanction->levee ? 'Oui' : 'Non' }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="5">Aucune sanction.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
