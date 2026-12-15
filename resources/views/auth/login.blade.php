@extends('layouts.app')
@section('titre', 'Connexion')
@section('contenu')
@php($sansResumeErreurs = true)
<div class="row justify-content-center">
    <div class="col-sm-10 col-md-6 col-lg-4">
        <div class="card shadow-sm mt-4">
            <div class="card-body p-4">
                <h1 class="h4 mb-1 text-center">Connexion</h1>
                <p class="text-muted small text-center">Personnel et adhérents</p>
                @error('email')<div class="alert alert-danger py-2" role="alert">{{ $message }}</div>@enderror
                <form method="POST" action="{{ route('login.post') }}" novalidate data-valider>
                    @csrf
                    <div class="mb-3">
                        <label for="email" class="form-label">Adresse e-mail</label>
                        <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}" required maxlength="150" autocomplete="username" autofocus>
                        <div class="invalid-feedback">Saisissez une adresse e-mail valide.</div>
                    </div>
                    <div class="mb-3">
                        <label for="mot_de_passe" class="form-label">Mot de passe</label>
                        <input type="password" class="form-control" id="mot_de_passe" name="mot_de_passe" required autocomplete="current-password">
                        <div class="invalid-feedback">Saisissez votre mot de passe.</div>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Se connecter</button>
                </form>
                <p class="small text-muted mt-3 mb-0">Mot de passe oublié ? Adressez-vous au guichet de la bibliothèque : un mot de passe provisoire vous sera remis.</p>
            </div>
        </div>
    </div>
</div>
@endsection
