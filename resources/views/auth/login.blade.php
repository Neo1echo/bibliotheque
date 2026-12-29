@extends('layouts.app')

@section('contenu')
    <main class="connexion">
        <div class="connexion-image">
            <div>
                <h1>Chaque livre à sa place.</h1>
                <p>Livres, adhérents, emprunts et réservations, au même endroit.</p>
            </div>
            <img src="/images/livres.svg" alt="">
        </div>

        <div class="connexion-formulaire">
            <h2>Connexion</h2>
            @include('partials.messages')

            <form class="formulaire" method="POST" action="/login">
                @csrf

                <div class="champ">
                    <label for="email">Email</label>
                    <input type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="email" required>
                </div>

                <div class="champ">
                    <label for="password">Mot de passe</label>
                    <div class="mot-de-passe">
                        <input type="password" id="password" name="password" autocomplete="current-password" required>
                    </div>
                </div>

                <button class="bouton" type="submit">Se connecter</button>
            </form>
        </div>
    </main>
@endsection
