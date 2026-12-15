@extends('layouts.app')
@section('titre', $adherent->nomComplet())
@section('contenu')
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">{{ $adherent->nomComplet() }}</h1>
        <div class="text-muted">N° <code>{{ $adherent->numero_adherent }}</code> · @include('partials.badge-statut', ['s' => $adherent->statut])
            @if ($ex = $adherent->exclusionEnCours())
                <span class="badge text-bg-danger">exclu {{ $ex->date_fin ? 'jusqu’au '.$ex->date_fin->format('d/m/Y') : '(fin fixée à la restitution)' }}</span>
            @endif
        </div>
    </div>
    <div class="d-flex flex-wrap gap-2">
        <a class="btn btn-primary" href="{{ route('gestion.prets.create', ['numero_adherent' => $adherent->numero_adherent]) }}"><i class="bi bi-journal-plus" aria-hidden="true"></i> Nouveau prêt</a>
        <a class="btn btn-outline-secondary" href="{{ route('gestion.adherents.edit', $adherent) }}">Modifier</a>
        @if ($adherent->email)
        <form method="POST" action="{{ route('gestion.adherents.mdp', $adherent) }}" data-confirm="Générer un nouveau mot de passe provisoire ?">@csrf
            <button class="btn btn-outline-secondary">Mot de passe provisoire</button></form>
        @endif
        @if ($adherent->estActif())
            <form method="POST" action="{{ route('gestion.adherents.desactiver', $adherent) }}" data-confirm="Désactiver cet adhérent ?">@csrf
                <button class="btn btn-outline-danger">Désactiver</button></form>
        @else
            <form method="POST" action="{{ route('gestion.adherents.reactiver', $adherent) }}">@csrf<button class="btn btn-outline-success">Réactiver</button></form>
        @endif
        @if ($adherent->emprunts->isEmpty())
            <form method="POST" action="{{ route('gestion.adherents.destroy', $adherent) }}" data-confirm="Supprimer définitivement cet adhérent ?">@csrf @method('DELETE')
                <button class="btn btn-danger">Supprimer</button></form>
        @endif
    </div>
</div>
<div class="row g-3">
    <div class="col-lg-4">
        <div class="card shadow-sm"><div class="card-body small">
            <h2 class="h6">Coordonnées</h2>
            <dl class="row mb-0">
                <dt class="col-5">E-mail</dt><dd class="col-7">{{ $adherent->email ?? 'pas de compte en ligne' }}</dd>
                <dt class="col-5">Téléphone</dt><dd class="col-7">{{ $adherent->telephone ?? '—' }}</dd>
                <dt class="col-5">Adresse</dt><dd class="col-7">{{ $adherent->adresse ?? '—' }}</dd>
                <dt class="col-5">Adhésion</dt><dd class="col-7">{{ $adherent->date_adhesion->format('d/m/Y') }}</dd>
            </dl>
        </div></div>
        <div class="card shadow-sm mt-3"><div class="card-body small">
            <h2 class="h6">Réservations</h2>
            @forelse ($adherent->reservations->take(10) as $r)
                <div class="border-bottom py-1">{{ $r->livre->titre }} @include('partials.badge-statut', ['s' => $r->statut])</div>
            @empty <p class="text-muted mb-0">Aucune.</p> @endforelse
        </div></div>
        <div class="card shadow-sm mt-3"><div class="card-body small">
            <h2 class="h6">Sanctions</h2>
            @forelse ($adherent->sanctions as $s)
                <div class="border-bottom py-1">@include('partials.badge-statut', ['s' => $s->type]) {{ $s->motif }}
                    · {{ $s->date_debut->format('d/m/Y') }} @if ($s->date_fin) → {{ $s->date_fin->format('d/m/Y') }} @endif
                    @if ($s->levee)<span class="badge text-bg-light">levée</span>@endif</div>
            @empty <p class="text-muted mb-0">Aucune.</p> @endforelse
        </div></div>
    </div>
    <div class="col-lg-8">
        <div class="card shadow-sm"><div class="card-body">
            <h2 class="h6">Emprunts (en cours et historique)</h2>
            <div class="table-responsive">
            <table class="table table-sm align-middle">
                <thead><tr><th>Ouvrage</th><th>Exemplaire</th><th>Emprunté</th><th>Retour prévu</th><th>Statut</th><th></th></tr></thead>
                <tbody>
                @forelse ($adherent->emprunts as $e)
                    <tr>
                        <td>{{ $e->exemplaire->livre->titre }}</td>
                        <td><code>{{ $e->exemplaire->code_barre }}</code></td>
                        <td>{{ $e->date_emprunt->format('d/m/Y') }}</td>
                        <td>{{ $e->date_retour_prevue->format('d/m/Y') }} @if ($e->estEnRetard())<span class="badge text-bg-danger">{{ $e->joursDeRetard() }} j</span>@endif</td>
                        <td>@include('partials.badge-statut', ['s' => $e->statut])</td>
                        <td class="text-end">
                            @if ($e->statut === 'en_cours')
                            <form method="POST" action="{{ route('gestion.prets.prolonger', $e) }}" class="d-inline">@csrf<button class="btn btn-sm btn-outline-primary">Prolonger</button></form>
                            @endif
                            <a class="btn btn-sm btn-outline-secondary" href="{{ route('gestion.prets.show', $e) }}">Détail</a>
                        </td>
                    </tr>
                @empty <tr><td colspan="6" class="text-muted">Aucun emprunt.</td></tr> @endforelse
                </tbody>
            </table>
            </div>
        </div></div>
    </div>
</div>
@endsection
