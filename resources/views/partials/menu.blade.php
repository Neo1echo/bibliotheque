<nav class="menu" id="menu" aria-label="Menu principal">
    <div class="menu-interieur">
        <a class="marque" href="/">Bibliothèque</a>

        <div class="menu-groupe">
            <a href="/" @if(request()->is('/')) aria-current="page" @endif>Accueil</a>
        </div>

        <div class="menu-groupe">
            <p>Au guichet</p>
            <a href="/emprunts" @if(request()->is('emprunts*')) aria-current="page" @endif>Emprunts</a>
            <a href="/reservations" @if(request()->is('reservations*')) aria-current="page" @endif>Réservations</a>
            <a href="/adherents" @if(request()->is('adherents*')) aria-current="page" @endif>Adhérents</a>
            <a href="/sanctions" @if(request()->is('sanctions*')) aria-current="page" @endif>Sanctions</a>
            <a href="/notifications" @if(request()->is('notifications*')) aria-current="page" @endif>Notifications</a>
        </div>

        <div class="menu-groupe">
            <p>Catalogue</p>
            <a href="/livres" @if(request()->is('livres*')) aria-current="page" @endif>Livres</a>
            <a href="/exemplaires" @if(request()->is('exemplaires*')) aria-current="page" @endif>Exemplaires</a>
            <a href="/auteurs" @if(request()->is('auteurs*')) aria-current="page" @endif>Auteurs</a>
            <a href="/categories" @if(request()->is('categories*')) aria-current="page" @endif>Catégories</a>
        </div>

        @if(auth('web')->user()->estAdministrateur())
            <div class="menu-groupe">
                <p>Administration</p>
                <a href="/personnel" @if(request()->is('personnel*')) aria-current="page" @endif>Personnel</a>
                <a href="/parametres" @if(request()->is('parametres*')) aria-current="page" @endif>Paramètres</a>
                <a href="/rapports" @if(request()->is('rapports*')) aria-current="page" @endif>Rapports</a>
                <a href="/journal" @if(request()->is('journal*')) aria-current="page" @endif>Journal</a>
            </div>
        @endif

        <div class="menu-compte">
            <a href="/mot-de-passe" title="Changer mon mot de passe">{{ auth('web')->user()->nom }}</a>
            <form method="POST" action="/logout">
                @csrf
                <button class="bouton bouton-secondaire bouton-petit" type="submit">Se déconnecter</button>
            </form>
        </div>
    </div>
</nav>
