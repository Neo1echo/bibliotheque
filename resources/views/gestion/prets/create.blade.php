@extends('layouts.app')
@section('titre', 'Nouveau prêt')
@section('contenu')
<h1 class="h3 mb-3">Nouveau prêt au guichet</h1>
<div class="row g-3">
    <div class="col-lg-5">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">1. Identifier l’adhérent</h2>
            <form method="GET" action="{{ route('gestion.prets.create') }}" class="mb-2" role="search">
                <label for="recherche-adherent" class="form-label small">Numéro d’adhérent, ou nom pour rechercher</label>
                <div class="input-group">
                    <input id="recherche-adherent" name="numero_adherent" class="form-control" value="{{ request('numero_adherent') }}" autocomplete="off"
                           data-recherche-adherent="{{ route('gestion.adherents.recherche') }}" autofocus>
                    <button class="btn btn-outline-primary">Vérifier</button>
                </div>
            </form>
            <div id="suggestions-adherents" class="list-group small mb-2" aria-live="polite"></div>
            @if (request('numero_adherent') && ! $adherent)
                <div class="alert alert-danger py-2">Aucun adhérent ne porte ce numéro.</div>
            @elseif ($adherent)
                <div class="border rounded p-2 {{ $eligibilite ? 'border-danger' : 'border-success' }}">
                    <strong>{{ $adherent->nomComplet() }}</strong> · <code>{{ $adherent->numero_adherent }}</code><br>
                    <span class="small">{{ $adherent->empruntsEnCours()->count() }} emprunt(s) en cours</span><br>
                    @if ($eligibilite)
                        <span class="text-danger"><i class="bi bi-x-circle" aria-hidden="true"></i> {{ $eligibilite }}</span>
                    @else
                        <span class="text-success"><i class="bi bi-check-circle" aria-hidden="true"></i> Peut emprunter (RM1, RM2, RM12 vérifiées)</span>
                    @endif
                    @php($misDeCote = $adherent->reservations()->where('statut', 'notifiee')->with('exemplaire', 'livre')->get())
                    @if ($misDeCote->isNotEmpty())
                        <div class="small mt-2">Exemplaires mis de côté pour lui :
                            @foreach ($misDeCote as $r)<br><code>{{ $r->exemplaire?->code_barre }}</code> {{ $r->livre->titre }}@endforeach
                        </div>
                    @endif
                </div>
            @endif
        </div></div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">2. Scanner l’exemplaire et valider</h2>
            <form method="POST" action="{{ route('gestion.prets.store') }}" novalidate data-valider>
                @csrf
                <input type="hidden" name="numero_adherent" value="{{ old('numero_adherent', $adherent?->numero_adherent) }}">
                <div class="mb-3">
                    <label for="code_barre" class="form-label">Code à barres de l’exemplaire</label>
                    <input id="code_barre" name="code_barre" class="form-control form-control-lg @error('code_barre') is-invalid @enderror" value="{{ old('code_barre') }}" required maxlength="50" @disabled(! $adherent || $eligibilite)>
                    <div class="invalid-feedback">@error('code_barre'){{ $message }}@else Scannez ou saisissez le code à barres.@enderror</div>
                </div>
                <div class="form-check mb-3">
                    {{-- RM4 / D17 : case obligatoire, non stockée --}}
                    <input class="form-check-input" type="checkbox" value="1" id="adherent_present" name="adherent_present" @disabled(! $adherent || $eligibilite)>
                    <label class="form-check-label" for="adherent_present">L’adhérent est présent au guichet (RM4)</label>
                </div>
                <button class="btn btn-primary" @disabled(! $adherent || $eligibilite)><i class="bi bi-journal-check" aria-hidden="true"></i> Valider le prêt</button>
            </form>
            <p class="small text-muted mt-3 mb-0">Le système vérifie que l’exemplaire n’est pas déjà emprunté (RM5) et qu’il n’est pas mis de côté pour un autre adhérent (RM16). La date de retour est calculée selon la catégorie (RM3).</p>
        </div></div>
    </div>
</div>
@endsection
