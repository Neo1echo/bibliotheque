<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Accueil · Bibliothèque</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
<nav class="navbar navbar-expand-xl navbar-dark bg-biblio shadow-sm">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="/">Bibliothèque</a>
    </div>
</nav>

<main class="container-xl py-4 flex-grow-1">
    <h1>Bienvenue à la bibliothèque</h1>
    <p class="lead">Gestion simple des livres</p>
    <a href="/livres" class="btn btn-primary">Voir les livres</a>
    <a href="/livres/ajouter" class="btn btn-success">Ajouter un livre</a>
</main>

<footer class="border-top py-3 text-center small text-muted mt-auto">
    Bibliothèque · Projet Laravel
</footer>
</body>
</html>
