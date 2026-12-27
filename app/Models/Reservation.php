<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }
}
