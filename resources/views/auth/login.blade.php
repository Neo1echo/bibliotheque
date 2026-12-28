@extends('layouts.app')

@section('contenu')
    <div class="connexion row g-0">
        <div class="connexion-image col-lg-6 d-flex flex-column justify-content-between p-4 p-lg-5 pb-0 pb-lg-0">
            <div class="mb-4">
                <h1>Chaque livre à sa place.</h1>
                <p>Livres, adhérents, emprunts et réservations, au même endroit.</p>
            </div>
            <img class="w-100" src="/images/livres.svg" alt="">
        </div>

        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4">
            <form class="connexion-form w-100" method="POST" action="/login">
                @csrf

                <h2 class="mb-4">Connexion</h2>

                @include('partials.messages')

                <label for="email">Email</label>
                <input class="form-control mb-3" type="email" id="email" name="email" value="{{ old('email') }}" required>

                <label for="password">Mot de passe</label>
                <input class="form-control mb-4" type="password" id="password" name="password" required>

                <button class="btn btn-primary w-100 py-3" type="submit">Se connecter</button>
            </form>
        </div>
    </div>
@endsection