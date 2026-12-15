<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Emprunt extends Model
{
    public const EN_COURS = 'en_cours';
    public const RENDU = 'rendu';
    public const PERDU = 'perdu';

    protected $fillable = ['adherent_id', 'exemplaire_id', 'type', 'date_emprunt', 'date_retour_prevue'];

    protected function casts(): array
    {
        return [
            'date_emprunt' => 'datetime',
            'date_retour_prevue' => 'date',
            'date_retour_effective' => 'datetime',
        ];
    }

    public function adherent(): BelongsTo
    {
        return $this->belongsTo(Adherent::class);
    }

    public function exemplaire(): BelongsTo
    {
        return $this->belongsTo(Exemplaire::class);
    }

    public function agentPret(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pret_par');
    }

    public function agentRetour(): BelongsTo
    {
        return $this->belongsTo(User::class, 'retour_par');
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(Sanction::class);
    }

    /** RM3 : date de retour = date d'emprunt + durée de la catégorie. */
    public static function calculerDateRetour(Carbon $dateEmprunt, int $dureeJours): Carbon
    {
        return $dateEmprunt->copy()->startOfDay()->addDays($dureeJours);
    }

    /** Jours de retard à une date donnée (0 si pas en retard). Le retard n'est jamais stocké. */
    public function joursDeRetard(?Carbon $a = null): int
    {
        $a = ($a ?? now())->copy()->startOfDay();
        $prevue = $this->date_retour_prevue->copy()->startOfDay();

        return $a->greaterThan($prevue) ? (int) $prevue->diffInDays($a) : 0;
    }

    public function estEnRetard(): bool
    {
        return $this->statut === self::EN_COURS && $this->joursDeRetard() > 0;
    }

    public function scopeEnCours(Builder $q): Builder
    {
        return $q->where('statut', self::EN_COURS);
    }

    public function scopeEnRetard(Builder $q): Builder
    {
        return $q->where('statut', self::EN_COURS)->whereDate('date_retour_prevue', '<', today());
    }
}
