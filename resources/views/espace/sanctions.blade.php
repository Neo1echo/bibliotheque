@extends('layouts.app')
@section('titre', 'Mes sanctions')
@section('contenu')
<h1 class="h3 mb-3">Mes sanctions</h1>
<div class="table-responsive">
<table class="table align-middle">
    <thead><tr><th>Type</th><th>Motif</th><th>Ouvrage</th><th>Début</th><th>Fin</th><th>État</th></tr></thead>
    <tbody>
    @forelse ($sanctions as $s)
        <tr>
            <td>@include('partials.badge-statut', ['s' => $s->type])</td>
            <td>{{ $s->motif }}</td>
            <td>{{ $s->emprunt?->exemplaire->livre->titre ?? '—' }}</td>
            <td>{{ $s->date_debut->format('d/m/Y') }}</td>
            <td>{{ $s->date_fin?->format('d/m/Y') ?? ($s->type === 'exclusion' ? 'fixée à la restitution' : '—') }}</td>
            <td>{{ $s->levee ? 'levée le '.$s->date_levee->format('d/m/Y') : ($s->estActive() ? 'en cours' : 'terminée') }}</td>
        </tr>
    @empty <tr><td colspan="6" class="text-muted">Aucune sanction.</td></tr> @endforelse
    </tbody>
</table>
</div>
{{ $sanctions->links() }}
@endsection
