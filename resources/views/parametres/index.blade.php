@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Paramètres</h1>
    </div>
    <p class="aide">Ces règles sont utilisées par tout le site. Une modification s'applique tout de suite.</p>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Règle</th>
                    <th>Valeur</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($parametres as $parametre)
                <tr>
                    <td>{{ $parametre->libelle() }}</td>
                    <td>{{ $parametre->valeur }}</td>
                    <td>
                        <div class="actions">
                            <a class="bouton bouton-secondaire bouton-petit" href="/parametres/{{ $parametre->cle }}/edit">Modifier</a>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="3">Aucun paramètre.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
