<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bibliothèque</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
</head>
<body>
    <nav class="bg-primary p-3">
        <a class="text-white fs-4 text-decoration-none" href="/">Bibliothèque</a>
        @auth
        <div class="d-flex flex-wrap gap-3 mt-2">
            <a class="text-white" href="/auteurs">Auteurs</a>
            <a class="text-white" href="/categories">Catégories</a>
            <a class="text-white" href="/livres">Livres</a>
            <a class="text-white" href="/exemplaires">Exemplaires</a>
            <a class="text-white" href="/adherents">Adhérents</a>
            <a class="text-white" href="/emprunts">Emprunts</a>
            <a class="text-white" href="/reservations">Réservations</a>
            <a class="text-white" href="/sanctions">Sanctions</a>
            <a class="text-white" href="/notifications">Notifications</a>
            <a class="text-white" href="/parametres">Paramètres</a>
            <a class="text-white" href="/journal">Journal</a>
        </div>
        <form class="mt-2" method="POST" action="/logout">
            @csrf
            <button class="btn btn-light btn-sm" type="submit">Se déconnecter</button>
        </form>
        @endauth
    </nav>

    <div class="container my-4">
        @if(session('successMsg'))
            <div class="alert alert-success">{{ session('successMsg') }}</div>
        @endif

        @if(session('errorMsg'))
            <div class="alert alert-danger">{{ session('errorMsg') }}</div>
        @endif

        @foreach($errors->all() as $message)
            <div class="alert alert-danger">{{ $message }}</div>
        @endforeach

        @yield('contenu')
    </div>
</body>
</html>
