<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Exemplaire extends Model
{
    public function livre()
    {
        return $this->belongsTo(Livre::class);
    }
}
