@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Sanctions</h1>
    </div>
    <p class="aide">Elles sont créées automatiquement après un retard ou une perte.</p>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Adhérent</th>
                    <th>Type</th>
                    <th>Motif</th>
                    <th>Livre</th>
                    <th>Début</th>
                    <th>Fin</th>
                    <th>État</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sanctions as $sanction)
                <tr>
                    <td>{{ $sanction->adherent->nomComplet() }}</td>
                    <td>{{ ucfirst($sanction->type) }}</td>
                    <td>{{ $sanction->motif }}</td>
                    <td>{{ $sanction->emprunt->exemplaire->livre->titre }}</td>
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
                    <td>
                        <div class="actions">
                            @if(! $sanction->levee)
                                <a class="bouton bouton-secondaire bouton-petit" href="/sanctions/{{ $sanction->id }}/edit">Lever</a>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="8">Aucune sanction.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
