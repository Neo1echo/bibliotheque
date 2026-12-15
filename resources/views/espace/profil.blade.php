@extends('layouts.app')
@section('titre', 'Mon profil')
@section('contenu')
<h1 class="h3 mb-3">Mon profil</h1>
<div class="row g-3">
    <div class="col-lg-6">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Mes données</h2>
            <dl class="row small">
                <dt class="col-5">Nom</dt><dd class="col-7">{{ $adherent->nomComplet() }}</dd>
                <dt class="col-5">N° d’adhérent</dt><dd class="col-7">{{ $adherent->numero_adherent }}</dd>
                <dt class="col-5">E-mail</dt><dd class="col-7">{{ $adherent->email }}</dd>
                <dt class="col-5">Adhésion</dt><dd class="col-7">{{ $adherent->date_adhesion->format('d/m/Y') }}</dd>
            </dl>
            <form method="POST" action="{{ route('espace.profil.update') }}" novalidate data-valider>
                @csrf @method('PUT')
                <div class="mb-2"><label for="telephone" class="form-label">Téléphone</label>
                    <input id="telephone" name="telephone" type="tel" class="form-control @error('telephone') is-invalid @enderror" value="{{ old('telephone', $adherent->telephone) }}" maxlength="20" pattern="[0-9 +().\-]*">
                    <div class="invalid-feedback">Chiffres, espaces et + ( ) . - uniquement.</div></div>
                <div class="mb-3"><label for="adresse" class="form-label">Adresse</label>
                    <input id="adresse" name="adresse" class="form-control" value="{{ old('adresse', $adherent->adresse) }}" maxlength="255"></div>
                <button class="btn btn-primary">Enregistrer</button>
                <a class="btn btn-outline-secondary" href="{{ route('mot-de-passe.edit') }}">Changer mon mot de passe</a>
            </form>
        </div></div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm border-info"><div class="card-body small">
            <h2 class="h6"><i class="bi bi-shield-lock" aria-hidden="true"></i> Protection de vos données personnelles</h2>
            <p>Conformément à la loi n° 09-08 relative à la protection des personnes physiques à l’égard du traitement des données à caractère personnel,
                la bibliothèque ne collecte que les données utiles à la gestion des prêts : identité, coordonnées et numéro d’adhérent.</p>
            <p>Ces données servent uniquement à gérer vos emprunts, réservations et sanctions. Elles ne sont accessibles qu’au personnel de la bibliothèque et ne sont jamais cédées à des tiers.</p>
            <p class="mb-0">Vous pouvez consulter vos données sur cette page et corriger vos coordonnées. Pour toute autre rectification, adressez-vous au guichet.</p>
        </div></div>
    </div>
</div>
@endsection
