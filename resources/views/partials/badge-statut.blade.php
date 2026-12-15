@php
    $couleurs = [
        'disponible' => 'success', 'emprunte' => 'primary', 'reserve' => 'warning', 'perdu' => 'dark',
        'en_cours' => 'primary', 'rendu' => 'success',
        'en_attente' => 'secondary', 'notifiee' => 'warning', 'honoree' => 'success', 'annulee' => 'light', 'expiree' => 'dark',
        'actif' => 'success', 'desactive' => 'secondary',
        'avertissement' => 'warning', 'exclusion' => 'danger',
    ];
    $libelles = [
        'emprunte' => 'emprunté', 'reserve' => 'réservé', 'en_cours' => 'en cours', 'en_attente' => 'en attente',
        'notifiee' => 'notifiée', 'honoree' => 'honorée', 'annulee' => 'annulée', 'expiree' => 'expirée', 'desactive' => 'désactivé',
    ];
@endphp
<span class="badge text-bg-{{ $couleurs[$s] ?? 'secondary' }}">{{ $libelles[$s] ?? $s }}</span>
