<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Exemplaire extends Model
{
    public const DISPONIBLE = 'disponible';
    public const EMPRUNTE = 'emprunte';
    public const RESERVE = 'reserve';
    public const PERDU = 'perdu';

    /** Le statut est géré par le système (F-CAT-04) : il n'est pas modifiable par formulaire. */
    protected $fillable = ['livre_id', 'code_barre', 'etat'];

    public function livre(): BelongsTo
    {
        return $this->belongsTo(Livre::class);
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class);
    }

    public function empruntEnCours(): HasOne
    {
        return $this->hasOne(Emprunt::class)->where('statut', Emprunt::EN_COURS);
    }

    public function estDisponible(): bool
    {
        return $this->statut === self::DISPONIBLE;
    }
}
