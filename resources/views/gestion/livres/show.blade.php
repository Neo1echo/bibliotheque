@extends('layouts.app')
@section('titre', $livre->titre)
@section('contenu')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ $livre->titre }}</h1>
        <div class="text-muted">{{ $livre->auteurs->pluck('nom')->join(', ') }} · {{ $livre->categorie->nom }} ({{ $livre->categorie->duree_pret_jours }} jours de prêt)</div>
        <div class="small">Cote <code>{{ $livre->cote }}</code> · ISBN {{ $livre->isbn ?? '—' }} · {{ $livre->editeur ?? '—' }} {{ $livre->annee }}</div>
    </div>
    <div class="d-flex gap-2">
        <a class="btn btn-outline-secondary" href="{{ route('gestion.livres.edit', $livre) }}">Modifier</a>
        <form method="POST" action="{{ route('gestion.livres.destroy', $livre) }}" data-confirm="Supprimer définitivement cet ouvrage et ses exemplaires ?">
            @csrf @method('DELETE')<button class="btn btn-outline-danger">Supprimer</button>
        </form>
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-8">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Exemplaires ({{ $livre->exemplaires->count() }})</h2>
            <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr><th>Code à barres</th><th>État</th><th>Statut</th><th>Emprunteur</th><th></th></tr></thead>
                <tbody>
                @forelse ($livre->exemplaires as $ex)
                <tr>
                    <td><code>{{ $ex->code_barre }}</code></td>
                    <td>
                        <form method="POST" action="{{ route('gestion.exemplaires.update', $ex) }}" class="d-flex gap-1">
                            @csrf @method('PUT')
                            <input type="hidden" name="code_barre" value="{{ $ex->code_barre }}">
                            <label class="visually-hidden" for="etat-{{ $ex->id }}">État</label>
                            <select id="etat-{{ $ex->id }}" name="etat" class="form-select form-select-sm w-auto">
                                @foreach (['neuf' => 'neuf', 'bon' => 'bon', 'abime' => 'abîmé'] as $v => $lib)
                                    <option value="{{ $v }}" @selected($ex->etat === $v)>{{ $lib }}</option>
                                @endforeach
                            </select>
                            <button class="btn btn-sm btn-outline-secondary" title="Enregistrer l’état"><i class="bi bi-check" aria-hidden="true"></i><span class="visually-hidden">Enregistrer</span></button>
                        </form>
                    </td>
                    <td>@include('partials.badge-statut', ['s' => $ex->statut])</td>
                    <td>@if ($ex->empruntEnCours)<a href="{{ route('gestion.adherents.show', $ex->empruntEnCours->adherent) }}">{{ $ex->empruntEnCours->adherent->nomComplet() }}</a>@else — @endif</td>
                    <td class="text-end">
                        <form method="POST" action="{{ route('gestion.exemplaires.destroy', $ex) }}" data-confirm="Supprimer l’exemplaire {{ $ex->code_barre }} ?">
                            @csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger" title="Supprimer"><i class="bi bi-trash" aria-hidden="true"></i><span class="visually-hidden">Supprimer</span></button>
                        </form>
                    </td>
                </tr>
                @empty <tr><td colspan="5" class="text-muted">Aucun exemplaire.</td></tr> @endforelse
                </tbody>
            </table>
            </div>
            <form method="POST" action="{{ route('gestion.livres.exemplaires.store', $livre) }}" class="row g-2 align-items-end border-top pt-3" novalidate data-valider>
                @csrf
                <div class="col-sm-6">
                    <label for="code_barre" class="form-label small">Nouveau code à barres</label>
                    <input id="code_barre" name="code_barre" class="form-control form-control-sm" required maxlength="50" pattern="[A-Za-z0-9\-]+" value="{{ old('code_barre') }}">
                    <div class="invalid-feedback">Lettres, chiffres et tirets uniquement.</div>
                </div>
                <div class="col-sm-3">
                    <label for="etat" class="form-label small">État</label>
                    <select id="etat" name="etat" class="form-select form-select-sm"><option value="neuf">neuf</option><option value="bon" selected>bon</option><option value="abime">abîmé</option></select>
                </div>
                <div class="col-sm-3"><button class="btn btn-sm btn-primary w-100">Ajouter l’exemplaire</button></div>
            </form>
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body small">
            <h2 class="h6">File de réservations</h2>
            @forelse ($livre->reservations as $r)
                <div class="border-bottom py-1">{{ $r->adherent->nomComplet() }} @include('partials.badge-statut', ['s' => $r->statut])
                    @if ($r->statut === 'en_attente') <span class="text-muted">rang {{ $r->positionDansFile() }}</span>@endif</div>
            @empty <p class="text-muted mb-0">Aucune réservation active.</p> @endforelse
            <a href="{{ route('gestion.reservations.index') }}" class="d-inline-block mt-2">Gérer les réservations</a>
        </div></div>
    </div>
</div>
@endsection
