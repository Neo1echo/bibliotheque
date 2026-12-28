
@extends('layouts.app')

@section('contenu')

    <h1>Modifier une notification</h1>

    <form class="carte" method="POST" action="/notifications/{{ $notification->id }}">
        @csrf
        @method('PUT')

        <label for="adherent_id">Adhérent</label>

        <select class="form-control mb-3"
                id="adherent_id"
                name="adherent_id"
                required>

            @foreach($adherents as $adherent)
                <option value="{{ $adherent->id }}"
                    {{ $notification->adherent_id == $adherent->id ? 'selected' : '' }}>
                    {{ $adherent->nom }} {{ $adherent->prenom }}
                </option>
            @endforeach

        </select>

        <label for="message">Message</label>

        <textarea class="form-control mb-3"
                  id="message"
                  name="message"
                  rows="4"
                  required>{{ $notification->message }}</textarea>

        <button class="btn btn-primary" type="submit">
            Enregistrer
        </button>

    </form>

@endsection
