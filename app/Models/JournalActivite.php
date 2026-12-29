<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class JournalActivite extends Model
{
    // La table a created_at mais pas updated_at
    const UPDATED_AT = null;

    // RM17 : on peut ajouter une ligne, jamais la modifier ni la supprimer
    protected static function booted(): void
    {
        static::updating(function () {
            return false;
        });
        static::deleting(function () {
            return false;
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    // Écrire une ligne : qui, quoi, sur quel élément
    public static function noter($action, $table = null, $id = null, $details = null)
    {
        $ligne = new JournalActivite();
        $ligne->action = $action;
        $ligne->table_cible = $table;
        $ligne->cible_id = $id;
        $ligne->details = $details;
        $ligne->adresse_ip = request()->ip();
        $ligne->user_id = Auth::guard('web')->id();
        $ligne->adherent_id = Auth::guard('adherent')->id();
        $ligne->save();
    }

    // Le nom de celui qui a fait l'action
    public function acteur()
    {
        if ($this->user) {
            return $this->user->nom;
        }
        if ($this->adherent) {
            return $this->adherent->nomComplet();
        }

        return 'Système';
    }
}
