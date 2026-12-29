@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Journal d'activité</h1>
    </div>

    <form class="filtres" method="GET" action="/journal">
        <select name="user_id" aria-label="Personnel">
            <option value="">Tout le personnel</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}" @selected(request('user_id') == $user->id)>{{ $user->nom }}</option>
            @endforeach
        </select>
        <select name="action" aria-label="Action">
            <option value="">Toutes les actions</option>
            @foreach($actions as $action)
                <option value="{{ $action }}" @selected(request('action') === $action)>{{ $action }}</option>
            @endforeach
        </select>
        <input type="date" name="du" value="{{ request('du') }}" aria-label="Du">
        <input type="date" name="au" value="{{ request('au') }}" aria-label="Au">
        <button class="bouton bouton-secondaire" type="submit">Filtrer</button>
    </form>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Qui</th>
                    <th>Action</th>
                    <th>Élément</th>
                    <th>Détails</th>
                    <th>Adresse IP</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lignes as $ligne)
                <tr>
                    <td>{{ $ligne->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $ligne->acteur() }}</td>
                    <td>{{ $ligne->action }}</td>
                    <td>{{ $ligne->table_cible }} {{ $ligne->cible_id }}</td>
                    <td>{{ $ligne->details }}</td>
                    <td>{{ $ligne->adresse_ip }}</td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="6">Aucune activité.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $lignes->links('partials.pagination') }}
@endsection
