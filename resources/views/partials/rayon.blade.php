{{-- Utilisé par livres/index (personnel) et espace/catalogue (adhérent) --}}
<div class="choix" role="group" aria-label="Catégorie">
    <button class="bouton bouton-secondaire bouton-petit" type="button" data-filtre-categorie="" aria-pressed="true">Toutes les catégories</button>
    @foreach($livres->pluck('categorie')->unique('id')->sortBy('nom') as $categorie)
        <button class="bouton bouton-secondaire bouton-petit" type="button" data-filtre-categorie="{{ $categorie->id }}" aria-pressed="false">{{ $categorie->nom }}</button>
    @endforeach
</div>

<div class="entete">
    <p class="resultat" id="resultat" role="status">{{ $livres->count() }} résultat(s)</p>
    <div class="actions" role="group" aria-label="Affichage">
        <button class="bouton bouton-secondaire bouton-petit" type="button" data-vue="rayon">Rayon</button>
        <button class="bouton bouton-secondaire bouton-petit" type="button" data-vue="liste">Liste</button>
    </div>
</div>

<div id="vue-rayon">
    <ul class="rayon">
        {{-- Dans une bibliothèque, les livres sont rangés par cote --}}
        @foreach($livres->sortBy('cote') as $livre)
            <li data-cherchable="{{ $livre->titre }} {{ $livre->nomsAuteurs() }} {{ $livre->cote }} {{ $livre->isbn }} {{ $livre->categorie->nom }}" data-categorie="{{ $livre->categorie_id }}">
                <button class="livre {{ $livre->nbDisponibles() > 0 ? 'teinte-' . $livre->categorie_id % 6 : 'livre-sorti' }}" type="button" aria-label="{{ $livre->titre }}, voir la fiche">
                    <span class="livre-titre">{{ $livre->titre }}</span>
                    <span class="livre-cote">{{ $livre->cote }}</span>
                </button>

                <dialog aria-label="{{ $livre->titre }}">
                    <h3>{{ $livre->titre }}</h3>
                    <dl class="fiche">
                        <dt>Auteurs</dt> <dd>{{ $livre->nomsAuteurs() }}</dd>
                        <dt>Catégorie</dt> <dd>{{ $livre->categorie->nom }}</dd>
                        <dt>Cote</dt> <dd>{{ $livre->cote }}</dd>
                        <dt>Édition</dt> <dd>{{ $livre->editeur }} {{ $livre->annee }}</dd>
                        <dt>Durée de prêt</dt> <dd>{{ $livre->categorie->duree_pret_jours }} jours</dd>
                        <dt>Disponibles</dt> <dd>{{ $livre->nbDisponibles() }} sur {{ $livre->exemplaires->count() }}</dd>
                    </dl>
                    <div class="actions">
                        @if(auth('web')->check())
                            <a class="bouton" href="/livres/{{ $livre->id }}/edit">Modifier</a>
                        @else
                            <form method="POST" action="/espace/livres/{{ $livre->id }}/reserver">
                                @csrf
                                <button class="bouton" type="submit">Réserver</button>
                            </form>
                        @endif
                        <button class="bouton bouton-secondaire" type="button" data-fermer>Fermer</button>
                    </div>
                </dialog>
            </li>
        @endforeach
    </ul>
    <p class="legende">Un livre en pointillés n'a aucun exemplaire disponible. Cliquez sur un livre pour voir sa fiche.</p>
</div>
