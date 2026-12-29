@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Notifications</h1>
        <a class="bouton" href="/notifications/create">Envoyer un message</a>
    </div>

    <div class="tableau">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Adhérent</th>
                    <th>Message</th>
                    <th>Lue</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($notifications as $notification)
                <tr>
                    <td>{{ $notification->created_at->format('d/m/Y H:i') }}</td>
                    <td>{{ $notification->adherent->nomComplet() }}</td>
                    <td>{{ $notification->message }}</td>
                    <td>{{ $notification->lue ? 'Oui' : 'Non' }}</td>
                    <td>
                        <div class="actions">
                            <form method="POST" action="/notifications/{{ $notification->id }}" data-confirmation="Voulez-vous vraiment supprimer ?">
                                @csrf
                                @method('DELETE')
                                <button class="bouton bouton-danger bouton-petit" type="submit">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td class="vide" colspan="5">Aucune notification pour le moment.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
