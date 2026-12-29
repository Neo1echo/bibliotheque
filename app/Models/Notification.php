<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    // La table a created_at mais pas updated_at
    const UPDATED_AT = null;

    protected function casts(): array
    {
        return ['lue' => 'boolean'];
    }

    public function adherent()
    {
        return $this->belongsTo(Adherent::class);
    }

    public static function envoyer($adherentId, $type, $message)
    {
        $notification = new Notification();
        $notification->adherent_id = $adherentId;
        $notification->type = $type;
        $notification->message = $message;
        $notification->save();
    }
}
