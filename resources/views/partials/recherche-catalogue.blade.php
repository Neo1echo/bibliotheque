{{-- F-CAT-05 : recherche par critère ; recherche instantanée en JavaScript (fetch), sans rechargement --}}
<form class="row g-2 mb-3" method="GET" role="search" data-recherche-instantanee="{{ $urlJson }}">
    <div class="col-md-3">
        <label class="visually-hidden" for="critere">Critère</label>
        <select class="form-select" id="critere" name="critere">
            @foreach (['tout' => 'Tous les critères', 'titre' => 'Titre', 'auteur' => 'Auteur', 'categorie' => 'Catégorie', 'isbn' => 'ISBN', 'cote' => 'Cote'] as $v => $lib)
                <option value="{{ $v }}" @selected(request('critere', 'tout') === $v)>{{ $lib }}</option>
            @endforeach
        </select>
    </div>
    <div class="col-md-7">
        <label class="visually-hidden" for="q">Rechercher un ouvrage</label>
        <input class="form-control" id="q" name="q" value="{{ request('q') }}" placeholder="Rechercher un ouvrage…" autocomplete="off" maxlength="100">
    </div>
    <div class="col-md-2"><button class="btn btn-outline-primary w-100">Rechercher</button></div>
</form>
<div id="resultats-instantanes" class="list-group mb-3 d-none" aria-live="polite"></div>
