@php($textes = [
    'disponible' => 'Disponible',
    'emprunte' => 'Emprunté',
    'reserve' => 'Mis de côté',
    'perdu' => 'Perdu',
    'en_cours' => 'En cours',
    'rendu' => 'Rendu',
    'en_attente' => 'En attente',
    'notifiee' => 'À retirer',
    'honoree' => 'Honorée',
    'annulee' => 'Annulée',
    'expiree' => 'Expirée',
    'actif' => 'Actif',
    'desactive' => 'Désactivé',
])
@php($verts = ['disponible', 'rendu', 'honoree', 'actif'])

<span class="statut {{ in_array($statut, $verts) ? 'statut-vert' : '' }}">{{ $textes[$statut] ?? $statut }}</span>
