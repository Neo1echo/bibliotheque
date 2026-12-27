<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sanction extends Model
{
    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }
}
