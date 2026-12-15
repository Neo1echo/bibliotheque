<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Livre extends Model
{
    protected $fillable = ['cote', 'isbn', 'titre', 'editeur', 'annee', 'categorie_id'];

    public function categorie(): BelongsTo
    {
        return $this->belongsTo(Categorie::class);
    }

    public function auteurs(): BelongsToMany
    {
        return $this->belongsToMany(Auteur::class, 'livre_auteur');
    }

    public function exemplaires(): HasMany
    {
        return $this->hasMany(Exemplaire::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function exemplairesDisponibles(): int
    {
        return $this->exemplaires()->where('statut', Exemplaire::DISPONIBLE)->count();
    }

    public function aUnExemplaireEmprunte(): bool
    {
        return $this->exemplaires()->where('statut', Exemplaire::EMPRUNTE)->exists();
    }

    /**
     * F-CAT-05 : recherche par titre, auteur, catégorie, ISBN ou cote.
     * Requête paramétrée par Eloquent (SEC-15) : la saisie n'est jamais concaténée au SQL.
     */
    public function scopeRecherche(Builder $q, ?string $terme, string $critere = 'tout'): Builder
    {
        $terme = trim((string) $terme);
        if ($terme === '') {
            return $q;
        }
        $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $terme).'%';

        return match ($critere) {
            'titre' => $q->where('titre', 'like', $like),
            'auteur' => $q->whereHas('auteurs', fn ($a) => $a->where('nom', 'like', $like)),
            'categorie' => $q->whereHas('categorie', fn ($c) => $c->where('nom', 'like', $like)),
            'isbn' => $q->where('isbn', 'like', $like),
            'cote' => $q->where('cote', 'like', $like),
            default => $q->where(fn ($w) => $w->where('titre', 'like', $like)
                ->orWhere('isbn', 'like', $like)
                ->orWhere('cote', 'like', $like)
                ->orWhereHas('auteurs', fn ($a) => $a->where('nom', 'like', $like))
                ->orWhereHas('categorie', fn ($c) => $c->where('nom', 'like', $like))),
        };
    }
}
