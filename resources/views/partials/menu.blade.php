<nav class="menu navbar navbar-expand-lg navbar-dark py-2">
    <div class="container">
        <a class="navbar-brand fs-4" href="/">Bibliothèque</a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-label="Ouvrir le menu">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto gap-lg-3">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Catalogue</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/livres">Livres</a></li>
                        <li><a class="dropdown-item" href="/auteurs">Auteurs</a></li>
                        <li><a class="dropdown-item" href="/categories">Catégories</a></li>
                        <li><a class="dropdown-item" href="/exemplaires">Exemplaires</a></li>
                    </ul>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Prêts</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/emprunts">Emprunts</a></li>
                        <li><a class="dropdown-item" href="/reservations">Réservations</a></li>
                        <li><a class="dropdown-item" href="/sanctions">Sanctions</a></li>
                    </ul>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="/adherents">Adhérents</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">Gestion</a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="/notifications">Notifications</a></li>
                        <li><a class="dropdown-item" href="/parametres">Paramètres</a></li>
                        <li><a class="dropdown-item" href="/journal">Journal</a></li>
                    </ul>
                </li>
            </ul>

            <form method="POST" action="/logout">
                @csrf
                <button class="btn btn-outline-light" type="submit">Se déconnecter</button>
            </form>
        </div>
    </div>
</nav>