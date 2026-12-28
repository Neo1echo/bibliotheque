@extends('layouts.app')

@section('contenu')
    <h1>Liste des réservations</h1>
    <a class="btn btn-primary mb-3" href="/reservations/create">Ajouter</a>

    <div class="table-responsive">
        <table class="table table-striped">
            <tr>
                <th>ID</th>
                <th>Adhérent</th>
                <th>Livre</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            @forelse($reservations as $reservation)
                <tr>
                    <td>{{ $reservation->id }}</td>
                    <td>{{ $reservation->adherent->nom }} {{ $reservation->adherent->prenom }}</td>
                    <td>{{ $reservation->livre->titre }}</td>
                    <td>{{ $reservation->date_reservation }}</td>
                    <td class="text-nowrap">
                        <a class="btn btn-success btn-sm" href="/reservations/{{ $reservation->id }}/edit">Modifier</a>
                        <form class="d-inline" method="POST" action="/reservations/{{ $reservation->id }}" onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm" type="submit">Supprimer</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Aucune réservation pour le moment.</td>
                </tr>
            @endforelse
        </table>
    </div>
@endsection
