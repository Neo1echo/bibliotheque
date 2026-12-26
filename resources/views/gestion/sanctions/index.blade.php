@extends('layouts.app')
@section('titre', 'Sanctions')
@section('contenu')
<h1 class="h3 mb-3">Sanctions</h1>
<a href="{{ route('gestion.sanctions.create') }}" class="btn btn-primary mb-3">Ajouter une sanction</a>
<ul class="nav nav-tabs mb-3">
    <li class="nav-item"><a class="nav-link {{ $vue === 'actives' ? 'active' : '' }}" href="{{ route('gestion.sanctions.index') }}">Actives</a></li>
    <li class="nav-item"><a class="nav-link {{ $vue === 'toutes' ? 'active' : '' }}" href="{{ route('gestion.sanctions.index', ['vue' => 'toutes']) }}">Toutes</a></li>
</ul>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Adhérent</th><th>Type</th><th>Motif</th><th>Début</th><th>Fin</th><th>Levée</th></tr></thead>
    <tbody>
    @forelse ($sanctions as $s)
        <tr>
            <td><a href="{{ route('gestion.adherents.show', $s->adherent) }}">{{ $s->adherent->nomComplet() }}</a></td>
            <td>@include('partials.badge-statut', ['s' => $s->type])</td>
            <td>{{ $s->motif }}</td>
            <td>{{ $s->date_debut->format('d/m/Y') }}</td>
            <td>{{ $s->date_fin?->format('d/m/Y') ?? ($s->type === 'exclusion' ? 'à la restitution' : '—') }}</td>
            <td style="min-width:16rem">
                @if ($s->levee)
                    <span class="small">Levée le {{ $s->date_levee->format('d/m/Y') }} par {{ $s->agentLevee?->nom }} : {{ $s->motif_levee }}</span>
                @else
                    <form method="POST" action="{{ route('gestion.sanctions.lever', $s) }}" class="d-flex gap-1" novalidate data-valider>@csrf
                        <label class="visually-hidden" for="motif-{{ $s->id }}">Motif de la levée</label>
                        <input id="motif-{{ $s->id }}" name="motif_levee" class="form-control form-control-sm" placeholder="Motif obligatoire" required minlength="3" maxlength="255">
                        <button class="btn btn-sm btn-outline-success">Lever</button>
                    </form>
                @endif
            </td>
        </tr>
    @empty <tr><td colspan="6" class="text-muted">Aucune sanction.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $sanctions->links() }}
@endsection
