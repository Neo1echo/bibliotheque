<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

/**
 * Ligne du journal d'activité (RM17). Écriture seule : toute modification ou suppression
 * depuis l'application est refusée ici, et par des déclencheurs en base sous MySQL.
 */
class JournalActivite extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'journal_activites';

    protected $fillable = ['user_id', 'adherent_id', 'action', 'table_cible', 'cible_id', 'details', 'adresse_ip'];

    protected function casts(): array
    {
        return ['created_at' => 'datetime'];
    }

    protected static function booted(): void
    {
        static::updating(fn () => throw new LogicException('RM17 : le journal ne peut pas être modifié.'));
        static::deleting(fn () => throw new LogicException('RM17 : le journal ne peut pas être supprimé.'));
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function adherent(): BelongsTo
    {
        return $this->belongsTo(Adherent::class);
    }

    public function auteur(): string
    {
        if ($this->user) {
            return $this->user->nom.' (personnel)';
        }
        if ($this->adherent) {
            return $this->adherent->nomComplet().' (adhérent)';
        }

        return $this->user_id === null && $this->adherent_id === null && $this->action !== 'connexion_echouee'
            ? 'Planificateur' : 'Anonyme';
    }
}
