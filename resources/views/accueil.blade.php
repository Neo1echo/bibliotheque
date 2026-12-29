@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>La bibliothèque aujourd'hui</h1>
        <a class="bouton" href="/emprunts/create">Nouveau prêt</a>
    </div>

    <ul class="chiffres">
        @foreach($chiffres as $nom => [$nombre, $page])
            <li><a href="{{ $page }}"><strong>{{ $nombre }}</strong> {{ $nom }}</a></li>
        @endforeach
    </ul>

    <section class="section">
        <h2>Livres à remettre aux adhérents</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Exemplaire</th>
                        <th>Adhérent</th>
                        <th>Avant le</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($aRetirer as $reservation)
                    <tr>
                        <td>{{ $reservation->livre->titre }}</td>
                        <td>{{ $reservation->exemplaire->code_barre }}</td>
                        <td>{{ $reservation->adherent->nomComplet() }}</td>
                        <td>{{ $reservation->date_limite_retrait->format('d/m/Y H:i') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="4">Aucun livre mis de côté.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Emprunts en retard</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Adhérent</th>
                        <th>Retour prévu</th>
                        <th>Retard</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($retards as $emprunt)
                    <tr>
                        <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                        <td>{{ $emprunt->adherent->nomComplet() }}</td>
                        <td>{{ $emprunt->date_retour_prevue->format('d/m/Y') }}</td>
                        <td><span class="statut statut-rouge">{{ $emprunt->joursRetard() }} jour(s)</span></td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="4">Aucun retard.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <div class="deux-colonnes">
        <section class="section">
            <h2>Les livres les plus empruntés</h2>
            {{-- --part : la largeur du livre, en % du plus emprunté --}}
            <ol class="pile">
                @forelse($topLivres as $titre => $nombre)
                    <li class="teinte-{{ $loop->iteration % 6 }}" style="--part: {{ round($nombre / $topLivres->max() * 100) }}%">
                        <span>{{ $titre }}</span> <span>{{ $nombre }}</span>
                    </li>
                @empty
                    <li>Aucun emprunt pour le moment.</li>
                @endforelse
            </ol>
        </section>

        <section class="section">
            <h2>Emprunts des 12 derniers mois</h2>
            <ol class="mois">
                @foreach($parMois as $mois => $nombre)
                    <li>{{ $nombre }}<span style="--part: {{ round($nombre / max(1, max($parMois)) * 100) }}"></span></li>
                @endforeach
            </ol>
            <ol class="mois-noms">
                @foreach($parMois as $mois => $nombre)
                    <li>{{ substr($mois, 0, 2) }}</li>
                @endforeach
            </ol>
        </section>
    </div>
@endsection
