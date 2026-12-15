@extends('layouts.app')
@section('titre', 'Restitutions')
@section('contenu')
<h1 class="h3 mb-3">Restitutions et pertes</h1>
<form class="row g-2 mb-3" method="GET" role="search">
    <div class="col-md-9"><label class="visually-hidden" for="q">Code à barres ou adhérent</label>
        <input class="form-control form-control-lg" id="q" name="q" value="{{ request('q') }}" placeholder="Scanner le code à barres ou saisir le nom / numéro de l’adhérent" autofocus></div>
    <div class="col-md-3"><button class="btn btn-primary btn-lg w-100">Rechercher</button></div>
</form>
@if (request('q'))
    @forelse ($emprunts as $e)
    <div class="card shadow-sm mb-2"><div class="card-body d-flex flex-wrap justify-content-between gap-3 align-items-center">
        <div>
            <strong>{{ $e->exemplaire->livre->titre }}</strong> · <code>{{ $e->exemplaire->code_barre }}</code><br>
            <span class="small">{{ $e->adherent->nomComplet() }} ({{ $e->adherent->numero_adherent }}) · retour prévu le {{ $e->date_retour_prevue->format('d/m/Y') }}</span>
            @if ($e->estEnRetard())<span class="badge text-bg-danger">{{ $e->joursDeRetard() }} jour(s) de retard</span>@else<span class="badge text-bg-success">à temps</span>@endif
        </div>
        <div class="d-flex flex-wrap gap-2 align-items-center">
            <form method="POST" action="{{ route('gestion.prets.restituer', $e) }}" class="d-flex gap-2 align-items-center">
                @csrf
                <div class="form-check m-0">
                    <input class="form-check-input" type="checkbox" value="1" name="adherent_present" id="present-{{ $e->id }}">
                    <label class="form-check-label small" for="present-{{ $e->id }}">Adhérent présent (RM4)</label>
                </div>
                <button class="btn btn-success"><i class="bi bi-box-arrow-in-down" aria-hidden="true"></i> Enregistrer le retour</button>
            </form>
            <form method="POST" action="{{ route('gestion.prets.perte', $e) }}" data-confirm="Déclarer cet exemplaire perdu ? L’adhérent sera exclu (RM11).">
                @csrf<button class="btn btn-outline-danger">Déclarer perdu</button>
            </form>
        </div>
    </div></div>
    @empty
        <p class="text-muted">Aucun emprunt en cours ne correspond.</p>
    @endforelse
@endif
@endsection
