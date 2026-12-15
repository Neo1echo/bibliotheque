<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/** Paramètre de gestion (clé, valeur entière), D8. */
class Parametre extends Model
{
    public const CREATED_AT = null;

    protected $primaryKey = 'cle';

    public $incrementing = false;

    protected $keyType = 'string';

    protected $fillable = ['cle', 'valeur'];

    protected function casts(): array
    {
        return ['valeur' => 'integer'];
    }
}
