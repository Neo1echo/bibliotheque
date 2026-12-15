@extends('layouts.app')
@section('titre', 'Mes notifications')
@section('contenu')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h3 m-0">Mes notifications</h1>
    <form method="POST" action="{{ route('espace.notifications.tout') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Tout marquer comme lu</button></form>
</div>
<div class="list-group">
@forelse ($notifications as $n)
    <div class="list-group-item d-flex justify-content-between align-items-start gap-2 {{ $n->lue ? '' : 'list-group-item-warning' }}" data-notification="{{ $n->id }}">
        <div>
            <span class="badge text-bg-{{ ['disponible' => 'success', 'retard' => 'warning', 'exclusion' => 'danger', 'fin_exclusion' => 'info'][$n->type] ?? 'secondary' }}">{{ str_replace('_', ' ', $n->type) }}</span>
            {{ $n->message }}
            <div class="small text-muted">{{ $n->created_at->format('d/m/Y H:i') }}</div>
        </div>
        @unless ($n->lue)
        <form method="POST" action="{{ route('espace.notifications.lue', $n) }}" data-marquer-lue>@csrf
            <button class="btn btn-sm btn-outline-secondary">Marquer comme lue</button></form>
        @endunless
    </div>
@empty
    <p class="text-muted">Aucune notification.</p>
@endforelse
</div>
<div class="mt-3">{{ $notifications->links() }}</div>
@endsection
