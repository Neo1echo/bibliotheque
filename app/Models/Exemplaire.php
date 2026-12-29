<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exemplaire extends Model
{
    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    // RM7 : l'exemplaire est libre. On le garde pour le premier de la file, sinon il est disponible.
    public function liberer()
    {
        $premiere = Reservation::where('livre_id', $this->livre_id)
            ->where('statut', 'en_attente')
            ->orderBy('rang')
            ->first();

        if ($premiere) {
            $premiere->mettreDeCote($this);
        } else {
            $this->statut = 'disponible';
            $this->save();
        }
    }
}
