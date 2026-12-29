@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Mon historique</h1>
    </div>

    <section class="section">
        <h2>Anciens emprunts</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Livre</th>
                        <th>Emprunté le</th>
                        <th>Terminé le</th>
                        <th>Statut</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($emprunts as $emprunt)
                    <tr>
                        <td>{{ $emprunt->exemplaire->livre->titre }}</td>
                        <td>{{ $emprunt->date_emprunt->format('d/m/Y') }}</td>
                        <td>{{ $emprunt->date_retour_effective->format('d/m/Y') }}</td>
                        <td>@include('partials.statut', ['statut' => $emprunt->statut])</td>
                    </tr>
                    @empty
                    <tr>
                        <td class="vide" colspan="4">Aucun ancien emprunt.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <section class="section">
        <h2>Mes sanctions</h2>
        <div class="tableau">
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Motif</th>
                        <th>Début</th>
                        <th>Fin</th>
                        <th>État</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sanctions as $sanction)
                    <tr>
                        <td>{{ ucfirst($sanction->type) }}</td>
                        <td>{{ $sanction->motif }}</td>
                        <td>{{ $sanction->date_debut->format('d/m/Y') }}</td>
                        <td>{{ $sanction->date_fin ? $sanction->date_fin->format('d/m/Y') : '—' }}</td>
                        <td>
                            @if($sanction->levee)
                                Levée le {{ $sanction->date_levee->format('d/m/Y') }} : {{ $sanction->motif_levee }}
                            @elseif($sanction->type === 'avertissement')
                                Enregistré
                            @elseif($sanction->date_fin && $sanction->date_fin < today())
                                Terminée
                            @else
                                En cours
                            @endif
                        </td>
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
