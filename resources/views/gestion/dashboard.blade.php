@extends('layouts.app')
@section('titre', 'Tableau de bord')
@section('contenu')
<h1 class="h3 mb-3">Tableau de bord</h1>
<div class="row g-3 mb-4">
    @foreach ([
        ['Emprunts en cours', $indicateurs['en_cours'], 'bi-journal-arrow-up', 'primary', route('gestion.prets.index')],
        ['Retards', $indicateurs['retards'], 'bi-alarm', 'danger', route('gestion.prets.index', ['vue' => 'retard'])],
        ['Réservations actives', $indicateurs['reservations'], 'bi-bookmark-star', 'warning', route('gestion.reservations.index')],
        ['Adhérents actifs', $indicateurs['actifs'], 'bi-people', 'success', route('gestion.adherents.index', ['statut' => 'actif'])],
        ['Adhérents exclus', $indicateurs['exclus'], 'bi-person-x', 'dark', route('gestion.adherents.index', ['situation' => 'exclu'])],
    ] as [$libelle, $valeur, $icone, $couleur, $lien])
    <div class="col-6 col-md-4 col-xl">
        <a href="{{ $lien }}" class="card text-decoration-none h-100 border-start border-4 border-{{ $couleur }} shadow-sm indicateur">
            <div class="card-body">
                <div class="text-muted small"><i class="bi {{ $icone }}" aria-hidden="true"></i> {{ $libelle }}</div>
                <div class="fs-2 fw-bold text-body">{{ $valeur }}</div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-4">
        <div class="card h-100 shadow-sm"><div class="card-body">
            <h2 class="h6 text-danger"><i class="bi bi-alarm" aria-hidden="true"></i> Retards</h2>
            @forelse ($retards as $e)
                <div class="small border-bottom py-1">
                    <a href="{{ route('gestion.adherents.show', $e->adherent) }}">{{ $e->adherent->nomComplet() }}</a> ·
                    {{ $e->exemplaire->livre->titre }} <span class="badge text-bg-danger">{{ $e->joursDeRetard() }} j</span>
                </div>
            @empty <p class="text-muted small mb-0">Aucun retard.</p> @endforelse
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100 shadow-sm"><div class="card-body">
            <h2 class="h6 text-warning-emphasis"><i class="bi bi-bookmark-check" aria-hidden="true"></i> Réservations à traiter</h2>
            @forelse ($aTraiter as $r)
                <div class="small border-bottom py-1">
                    {{ $r->adherent->nomComplet() }} · {{ $r->livre->titre }} ({{ $r->exemplaire?->code_barre }})
                    <span class="text-muted">avant le {{ $r->date_limite_retrait->format('d/m H:i') }}</span>
                </div>
            @empty <p class="text-muted small mb-0">Aucun exemplaire en attente de retrait.</p> @endforelse
        </div></div>
    </div>
    <div class="col-lg-4">
        <div class="card h-100 shadow-sm"><div class="card-body">
            <h2 class="h6"><i class="bi bi-hourglass-split" aria-hidden="true"></i> Exclusions proches de la fin</h2>
            @forelse ($finsProches as $s)
                <div class="small border-bottom py-1">{{ $s->adherent->nomComplet() }} · fin le {{ $s->date_fin->format('d/m/Y') }}</div>
            @empty <p class="text-muted small mb-0">Aucune dans les 3 prochains jours.</p> @endforelse
        </div></div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8"><div class="card shadow-sm"><div class="card-body">
        <h2 class="h6">Emprunts par mois</h2>
        <canvas id="graphe-mois" height="120" role="img" aria-label="Histogramme des emprunts par mois"></canvas>
    </div></div></div>
    <div class="col-lg-4"><div class="card shadow-sm"><div class="card-body">
        <h2 class="h6">Répartition par catégorie</h2>
        <canvas id="graphe-categories" height="220" role="img" aria-label="Répartition des emprunts par catégorie"></canvas>
    </div></div></div>
    <div class="col-12"><div class="card shadow-sm"><div class="card-body">
        <h2 class="h6">Ouvrages les plus empruntés</h2>
        <canvas id="graphe-top" height="90" role="img" aria-label="Ouvrages les plus empruntés"></canvas>
    </div></div></div>
</div>
<script type="application/json" id="donnees-graphiques">@json($graphiques)</script>
@endsection
@push('scripts')
<script src="{{ asset('vendor/chartjs/chart.umd.js') }}"></script>
<script src="{{ asset('js/dashboard.js') }}"></script>
@endpush
