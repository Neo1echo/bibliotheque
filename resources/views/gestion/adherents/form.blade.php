@extends('layouts.app')
@section('titre', $adherent->exists ? 'Modifier un adhérent' : 'Nouvel adhérent')
@section('contenu')
<h1 class="h3 mb-3">{{ $adherent->exists ? 'Modifier la fiche de '.$adherent->nomComplet() : 'Nouvel adhérent' }}</h1>
<form method="POST" action="{{ $adherent->exists ? route('gestion.adherents.update', $adherent) : route('gestion.adherents.store') }}" class="card card-body shadow-sm" novalidate data-valider>
    @csrf
    @if ($adherent->exists) @method('PUT') @endif
    <div class="row g-3">
        @foreach ([
            ['numero_adherent', 'Numéro d’adhérent', 'text', true, 30],
            ['nom', 'Nom', 'text', true, 100],
            ['prenom', 'Prénom', 'text', true, 100],
            ['email', 'E-mail (accès en ligne, facultatif)', 'email', false, 150],
            ['telephone', 'Téléphone', 'tel', false, 20],
            ['date_adhesion', 'Date d’adhésion', 'date', true, null],
        ] as [$champ, $libelle, $type, $requis, $max])
        <div class="col-md-6">
            <label for="{{ $champ }}" class="form-label">{{ $libelle }} @if ($requis)<span class="text-danger" aria-hidden="true">*</span>@endif</label>
            <input type="{{ $type }}" id="{{ $champ }}" name="{{ $champ }}" class="form-control @error($champ) is-invalid @enderror"
                   value="{{ old($champ, $champ === 'date_adhesion' ? optional($adherent->date_adhesion)->format('Y-m-d') : $adherent->$champ) }}"
                   @if ($requis) required @endif @if ($max) maxlength="{{ $max }}" @endif>
            <div class="invalid-feedback">@error($champ){{ $message }}@else Champ obligatoire ou invalide.@enderror</div>
        </div>
        @endforeach
        <div class="col-12">
            <label for="adresse" class="form-label">Adresse</label>
            <input id="adresse" name="adresse" class="form-control @error('adresse') is-invalid @enderror" value="{{ old('adresse', $adherent->adresse) }}" maxlength="255">
        </div>
    </div>
    @unless ($adherent->exists)
        <p class="form-text mt-3 mb-0">Si un e-mail est saisi, un mot de passe provisoire est généré et affiché une seule fois pour être remis à l’adhérent (F-AUTH-08).</p>
    @endunless
    <div class="mt-3 d-flex gap-2">
        <button class="btn btn-primary">Enregistrer</button>
        <a class="btn btn-outline-secondary" href="{{ $adherent->exists ? route('gestion.adherents.show', $adherent) : route('gestion.adherents.index') }}">Annuler</a>
    </div>
</form>
@endsection
