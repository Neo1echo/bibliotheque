<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Reservation extends Model
{
    public const EN_ATTENTE = 'en_attente';
    public const NOTIFIEE = 'notifiee';
    public const HONOREE = 'honoree';
    public const ANNULEE = 'annulee';
    public const EXPIREE = 'expiree';

    protected $fillable = [];

    protected function casts(): array
    {
        return [
            'date_reservation' => 'datetime',
            'date_notification' => 'datetime',
            'date_limite_retrait' => 'datetime',
        ];
    }

    public function adherent(): BelongsTo
    {
        return $this->belongsTo(Adherent::class);
    }

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class);
    }

    public function exemplaire(): BelongsTo
    {
        return $this->belongsTo(Exemplaire::class);
    }

    /** Réservation active : en attente ou notifiée (F-RES-05). */
    public function scopeActives(Builder $q): Builder
    {
        return $q->whereIn('statut', [self::EN_ATTENTE, self::NOTIFIEE]);
    }

    public function estActive(): bool
    {
        return in_array($this->statut, [self::EN_ATTENTE, self::NOTIFIEE], true);
    }

    /** Position dans la file : 1 + nombre de réservations en attente placées avant (RM7). */
    public function positionDansFile(): ?int
    {
        if ($this->statut !== self::EN_ATTENTE) {
            return null;
        }

        return 1 + static::where('livre_id', $this->livre_id)
            ->where('statut', self::EN_ATTENTE)
            ->where('rang', '<', $this->rang)
            ->count();
    }
}
