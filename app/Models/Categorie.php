<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Categorie extends Model
{
    protected $table = 'categories';

    protected $fillable = ['nom', 'duree_pret_jours'];

    public function livres(): HasMany
    {
        return $this->hasMany(Livre::class);
    }

    /** RM3 : durée de prêt de la catégorie. */
    public function dureeDePret(): int
    {
        return (int) $this->duree_pret_jours;
    }
}
