@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Nouveau prêt</h1>
    </div>
    <p class="aide">La date de retour dépend de la catégorie du livre.</p>

    <form class="formulaire" method="POST" action="/emprunts">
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
            <label for="exemplaire_id">Exemplaire</label>
            <select id="exemplaire_id" name="exemplaire_id" required>
                <option value="">-- Choisir un exemplaire --</option>
                @foreach($exemplaires as $exemplaire)
                    <option value="{{ $exemplaire->id }}" @selected(old('exemplaire_id') == $exemplaire->id)>{{ $exemplaire->livre->titre }} ({{ $exemplaire->code_barre }}){{ $exemplaire->statut === 'reserve' ? ' - mis de côté' : '' }}</option>
                @endforeach
            </select>
        </div>

        <div class="champ">
            <label class="case">
                <input type="checkbox" id="present" name="present" value="1" required>
                L'adhérent est présent au guichet
            </label>
        </div>

        <button class="bouton" type="submit">Enregistrer</button>
    </form>
@endsection
