@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Ajouter une réservation</h1>
    </div>
    <p class="aide">Si un exemplaire est disponible, il est mis de côté. Sinon, l'adhérent entre dans la file d'attente.</p>

    <form class="formulaire" method="POST" action="/reservations">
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
            <label for="livre_id">Livre</label>
            <select id="livre_id" name="livre_id" required>
                <option value="">-- Choisir un livre --</option>
                @foreach($livres as $livre)
                    <option value="{{ $livre->id }}" @selected(old('livre_id') == $livre->id)>{{ $livre->titre }}</option>
                @endforeach
            </select>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
