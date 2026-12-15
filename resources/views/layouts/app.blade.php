<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('titre', 'Accueil') · Bibliothèque</title>
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('vendor/bootstrap-icons/bootstrap-icons.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">
<a class="visually-hidden-focusable btn btn-light m-2 position-absolute" href="#contenu">Aller au contenu</a>
@php
    $personnel = auth('personnel')->user();
    $adherentConnecte = auth('adherent')->user();
    $route = request()->route()?->getName() ?? '';
    $actif = fn (string $prefixe) => str_starts_with($route, $prefixe) ? 'active' : '';
@endphp
<nav class="navbar navbar-expand-xl navbar-dark bg-biblio shadow-sm" aria-label="Navigation principale">
    <div class="container-fluid">
        <a class="navbar-brand fw-semibold" href="{{ route('accueil') }}"><i class="bi bi-book-half" aria-hidden="true"></i> Bibliothèque</a>
        @if ($personnel || $adherentConnecte)
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
            @if ($personnel && ! $personnel->doit_changer_mdp)
                <li class="nav-item"><a class="nav-link {{ $actif('gestion.dashboard') }}" href="{{ route('gestion.dashboard') }}">Tableau de bord</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('gestion.prets.create') }}" href="{{ route('gestion.prets.create') }}">Nouveau prêt</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('gestion.restitutions') }}" href="{{ route('gestion.restitutions.index') }}">Restitutions</a></li>
                <li class="nav-item"><a class="nav-link {{ $route === 'gestion.prets.index' ? 'active' : '' }}" href="{{ route('gestion.prets.index') }}">Prêts</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('gestion.reservations') }}" href="{{ route('gestion.reservations.index') }}">Réservations</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('gestion.adherents') }}" href="{{ route('gestion.adherents.index') }}">Adhérents</a></li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ $actif('gestion.livres') }}{{ $actif('gestion.auteurs') }}{{ $actif('gestion.categories') }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Catalogue</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('gestion.livres.index') }}">Ouvrages</a></li>
                        <li><a class="dropdown-item" href="{{ route('gestion.auteurs.index') }}">Auteurs</a></li>
                        <li><a class="dropdown-item" href="{{ route('gestion.categories.index') }}">Catégories</a></li>
                    </ul>
                </li>
                <li class="nav-item"><a class="nav-link {{ $actif('gestion.sanctions') }}" href="{{ route('gestion.sanctions.index') }}">Sanctions</a></li>
                @if ($personnel->estAdministrateur())
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ $actif('admin.') }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">Administration</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('admin.rapports.index') }}">Rapports</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.parametres.index') }}">Paramètres</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.personnel.index') }}">Comptes du personnel</a></li>
                        <li><a class="dropdown-item" href="{{ route('admin.journal.index') }}">Journal d’activité</a></li>
                    </ul>
                </li>
                @endif
            @elseif ($adherentConnecte && ! $adherentConnecte->doit_changer_mdp)
                <li class="nav-item"><a class="nav-link {{ $route === 'espace.accueil' ? 'active' : '' }}" href="{{ route('espace.accueil') }}">Mon espace</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('espace.catalogue') }}{{ $actif('espace.livre') }}" href="{{ route('espace.catalogue') }}">Catalogue</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('espace.emprunt') }}" href="{{ route('espace.emprunts') }}">Mes emprunts</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('espace.reservations') }}" href="{{ route('espace.reservations') }}">Mes réservations</a></li>
                <li class="nav-item"><a class="nav-link {{ $actif('espace.sanctions') }}" href="{{ route('espace.sanctions') }}">Mes sanctions</a></li>
                <li class="nav-item">
                    <a class="nav-link {{ $actif('espace.notifications') }}" href="{{ route('espace.notifications') }}">
                        Notifications
                        <span class="badge rounded-pill text-bg-warning {{ $notificationsNonLues ? '' : 'd-none' }}" id="compteur-notifications"
                              aria-label="{{ $notificationsNonLues }} non lue(s)">{{ $notificationsNonLues }}</span>
                    </a>
                </li>
            @endif
            </ul>
            <ul class="navbar-nav ms-lg-2">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-nowrap" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-person-circle" aria-hidden="true"></i>
                        {{ $personnel ? \Illuminate\Support\Str::before($personnel->nom, ' ') : $adherentConnecte?->prenom }}
                        @if ($personnel)<span class="badge text-bg-light ms-1">{{ $personnel->estAdministrateur() ? 'Admin' : 'Bibliothécaire' }}</span>@endif
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><span class="dropdown-item-text small text-muted">{{ $personnel?->nom ?? $adherentConnecte?->nomComplet() }}</span></li>
                        @if ($adherentConnecte && ! $adherentConnecte->doit_changer_mdp)
                            <li><a class="dropdown-item" href="{{ route('espace.profil') }}">Mon profil</a></li>
                        @endif
                        <li><a class="dropdown-item" href="{{ route('mot-de-passe.edit') }}">Changer le mot de passe</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}" class="m-0">
                                @csrf
                                <button class="dropdown-item" type="submit"><i class="bi bi-box-arrow-right" aria-hidden="true"></i> Déconnexion</button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
        @endif
    </div>
</nav>

<main id="contenu" class="container-xl py-4 flex-grow-1">
    @include('partials.flash')
    @yield('contenu')
</main>

<footer class="border-top py-3 text-center small text-muted">
    Bibliothèque universitaire · Projet 3IIR-G9 · {{ date('Y') }}
</footer>
<script src="{{ asset('vendor/bootstrap/bootstrap.bundle.min.js') }}"></script>
<script src="{{ asset('js/app.js') }}"></script>
@stack('scripts')
</body>
</html>
