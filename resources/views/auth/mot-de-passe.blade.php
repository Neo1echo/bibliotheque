@extends('layouts.app')
@section('titre', 'Changer le mot de passe')
@section('contenu')
<div class="row justify-content-center">
    <div class="col-md-7 col-lg-5">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4">Changer le mot de passe</h1>
                <p class="text-muted small">Au moins 8 caractères, avec au moins une lettre et un chiffre.</p>
                <form method="POST" action="{{ route('mot-de-passe.update') }}" novalidate data-valider>
                    @csrf @method('PUT')
                    <div class="mb-3">
                        <label for="mot_de_passe_actuel" class="form-label">Mot de passe actuel</label>
                        <input type="password" class="form-control @error('mot_de_passe_actuel') is-invalid @enderror" id="mot_de_passe_actuel" name="mot_de_passe_actuel" required autocomplete="current-password">
                        @error('mot_de_passe_actuel')<div class="invalid-feedback">{{ $message }}</div>@enderror
                    </div>
                    <div class="mb-3">
                        <label for="nouveau_mot_de_passe" class="form-label">Nouveau mot de passe</label>
                        <input type="password" class="form-control @error('nouveau_mot_de_passe') is-invalid @enderror" id="nouveau_mot_de_passe" name="nouveau_mot_de_passe" required minlength="8" pattern="(?=.*[A-Za-z])(?=.*[0-9]).{8,}" autocomplete="new-password">
                        <div class="invalid-feedback">@error('nouveau_mot_de_passe'){{ $message }}@else 8 caractères minimum, avec une lettre et un chiffre.@enderror</div>
                    </div>
                    <div class="mb-3">
                        <label for="nouveau_mot_de_passe_confirmation" class="form-label">Confirmer le nouveau mot de passe</label>
                        <input type="password" class="form-control" id="nouveau_mot_de_passe_confirmation" name="nouveau_mot_de_passe_confirmation" required autocomplete="new-password" data-identique="nouveau_mot_de_passe">
                        <div class="invalid-feedback">Les deux mots de passe ne correspondent pas.</div>
                    </div>
                    <button class="btn btn-primary">Enregistrer</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
