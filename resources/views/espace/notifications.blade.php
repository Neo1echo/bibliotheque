@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Mes notifications</h1>
    </div>

    <form class="filtres" method="POST" action="/espace/notifications/lues">
        @csrf
        <button class="bouton bouton-secondaire bouton-petit" type="submit">Tout marquer comme lu</button>
    </form>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Message</th>
                    <th>Lue</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                <tr>
                    <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $notification->message }}</td>
                    <td>{{ $notification->lue ? 'Oui' : 'Non' }}</td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="3">Aucune notification.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
