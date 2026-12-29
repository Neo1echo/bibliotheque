@extends('layouts.app')

@section('contenu')
    <div class="entete">
        <h1>Lever une sanction</h1>
    </div>
    <p class="aide">{{ ucfirst($sanction->type) }} de {{ $sanction->adherent->nomComplet() }} : {{ $sanction->motif }}</p>

    <form class="formulaire" method="POST" action="/sanctions/{{ $sanction->id }}">
        @csrf
        @method('PUT')

        <div class="champ">
            <label for="motif_levee">Pourquoi lever cette sanction ?</label>
            <input type="text" id="motif_levee" name="motif_levee" value="{{ old('motif_levee') }}" required>
        </div>

        <button class="bouton" type="submit">Lever la sanction</button>
    </form>
@endsection
