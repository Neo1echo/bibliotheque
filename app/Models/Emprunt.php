<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Emprunt extends Model
{
    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function exemplaire()
    {
        return $this->belongsTo(Exemplaire::class);
    }
}
