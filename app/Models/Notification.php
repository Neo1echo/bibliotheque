<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/** Notification interne affichée dans l'espace adhérent (D19). */
class Notification extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = ['adherent_id', 'type', 'message'];

    protected function casts(): array
    {
        return ['lue' => 'boolean', 'created_at' => 'datetime'];
    }

    public function adherent(): BelongsTo
    {
        return $this->belongsTo(Adherent::class);
    }

    public function marquerLue(): void
    {
        $this->lue = true;
        $this->save();
    }
}
