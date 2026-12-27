<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    protected $fillable = [
        'adherent_id',
        'message',
    ];

    public function adherent(): BelongsTo
    {
        return $this->belongsTo(Adherent::class);
    }
}