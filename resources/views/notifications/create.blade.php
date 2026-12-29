@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Envoyer un message</h1>
    </div>

    <form class="formulaire" method="POST" action="/notifications">
        @csrf

        <div class="champ">
            <label for="adherent_id">Adhérent</label>
            <select id="adherent_id" name="adherent_id" required>
                <option value="">-- Choisir un adhérent --</option>
                @foreach($adherents as $adherent)
                    <option value="{{ $adherent->id }}" @selected(old('adherent_id') == $adherent->id)>{{ $adherent->nomComplet() }} ({{ $adherent->numero_adherent }})</option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label for="message">Message</label>
            <input type="text" id="message" name="message" value="{{ old('message') }}" maxlength="255" required>
        </div>

        <button class="bouton" type="submit">Envoyer</button>
    </form>
@endsection
