
@extends('layouts.app')

@section('contenu')

    <h1>Liste des notifications</h1>

    <a class="btn btn-primary mb-3" href="/notifications/create">
        Ajouter une notification
    </a>

    <div class="table-responsive">
        <table class="table table-striped">

            <tr>
                <th>ID</th>
                <th>Adhérent</th>
                <th>Message</th>
                <th>Action</th>
            </tr>

            @forelse($notifications as $notification)
                <tr>
                    <td>{{ $notification->id }}</td>

                    <td>
                        {{ $notification->adherent->nom }}
                        {{ $notification->adherent->prenom }}
                    </td>

                    <td>{{ $notification->message }}</td>

                    <td class="text-nowrap">

                        <a class="btn btn-success btn-sm"
                           href="/notifications/{{ $notification->id }}/edit">
                            Modifier
                        </a>

                        <form class="d-inline"
                              method="POST"
                              action="/notifications/{{ $notification->id }}"
                              onsubmit="return confirm('Voulez-vous vraiment supprimer ?')">

                            @csrf
                            @method('DELETE')

                            <button class="btn btn-danger btn-sm" type="submit">
                                Supprimer
                            </button>

                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4">Aucune notification pour le moment.</td>
                </tr>
            @endforelse

        </table>
    </div>

@endsection
