@php($nonLues = auth('adherent')->user()->notifications()->where('lue', false)->count())

<nav class="menu" id="menu" aria-label="Menu principal">
    <div class="menu-interieur">
        <a class="marque" href="/espace">Bibliothèque</a>

        <div class="menu-groupe">
            <a href="/espace" @if(request()->is('espace')) aria-current="page" @endif>Mes emprunts</a>
            <a href="/espace/catalogue" @if(request()->is('espace/catalogue*')) aria-current="page" @endif>Catalogue</a>
            <a href="/espace/historique" @if(request()->is('espace/historique*')) aria-current="page" @endif>Historique</a>
            <a href="/espace/notifications" @if(request()->is('espace/notifications*')) aria-current="page" @endif>Notifications ({{ $nonLues }})</a>
            <a href="/espace/profil" @if(request()->is('espace/profil*')) aria-current="page" @endif>Mon profil</a>
        </div>

        <div class="menu-compte">
            <a href="/mot-de-passe" title="Changer mon mot de passe">{{ auth('adherent')->user()->nomComplet() }}</a>
            <form method="POST" action="/logout">
                @csrf
                <button class="bouton bouton-secondaire bouton-petit" type="submit">Se déconnecter</button>
            </form>
        </div>
    </div>
</nav>
