<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;600&family=Literata:wght@500;600&display=swap">
    <link rel="stylesheet" href="/css/style.css">
    <link rel="stylesheet" href="/css/menu.css">
    <link rel="stylesheet" href="/css/composants.css">
    <link rel="stylesheet" href="/css/pages.css">
</head>
<body>
@if(auth('web')->check() || auth('adherent')->check())
    <div class="page {{ auth('web')->check() ? '' : 'page-adherent' }}">
        <div class="barre-mobile">
            <a class="marque" href="/">Bibliothèque</a>
            <button class="bouton bouton-secondaire" type="button" id="bouton-menu" aria-expanded="false" aria-controls="menu">Menu</button>
        </div>

        @include(auth('web')->check() ? 'partials.menu' : 'partials.menu-adherent')

        <main class="contenu">
            @include('partials.messages')
            @yield('contenu')
        </main>
    </div>

    {{-- La fenêtre utilisée par confirmation.js --}}
    <dialog id="confirmation" aria-labelledby="confirmation-titre">
        <h2 id="confirmation-titre">Confirmer</h2>
        <p></p>
        <div class="actions">
            <button class="bouton" type="button" id="confirmer">Confirmer</button>
            <button class="bouton bouton-secondaire" type="button" id="refuser">Annuler</button>
        </div>
    </dialog>
@else
    @yield('contenu')
@endif

<script src="/js/menu.js"></script>
<script src="/js/messages.js"></script>
<script src="/js/confirmation.js"></script>
<script src="/js/tableau.js"></script>
<script src="/js/recherche.js"></script>
<script src="/js/rayon.js"></script>
<script src="/js/formulaire.js"></script>
</body>
</html>
