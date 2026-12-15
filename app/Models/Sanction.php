<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sanction extends Model
{
    public const AVERTISSEMENT = 'avertissement';
    public const EXCLUSION = 'exclusion';

    protected $fillable = [];

    protected function casts(): array
    {
        return [
            'date_debut' => 'date',
            'date_fin' => 'date',
            'date_levee' => 'datetime',
            'levee' => 'boolean',
        ];
    }

    public function adherent(): BelongsTo
    {
        return $this->belongsTo(Adherent::class);
    }

    public function emprunt(): BelongsTo
    {
        return $this->belongsTo(Emprunt::class);
    }

    public function agentLevee(): BelongsTo
    {
        return $this->belongsTo(User::class, 'levee_par');
    }

    /**
     * Sanction active : non levée et (pour une exclusion) date de fin vide ou >= aujourd'hui.
     * Un avertissement non levé est considéré comme actif.
     */
    public function scopeActives(Builder $q): Builder
    {
        return $q->where('levee', false)
            ->where(fn ($w) => $w->whereNull('date_fin')->orWhereDate('date_fin', '>=', today()));
    }

    public function estActive(): bool
    {
        return ! $this->levee && ($this->date_fin === null || $this->date_fin->gte(today()));
    }

    /** Date de fin d'une exclusion : date de départ (restitution ou perte) + durée (RM10, RM11, D16). */
    public static function calculerDateFin(\Carbon\Carbon $depart, int $dureeJours): \Carbon\Carbon
    {
        return $depart->copy()->startOfDay()->addDays($dureeJours);
    }
}
