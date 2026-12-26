<?php

namespace App\Models;

use App\Models\Auteur;
use App\Models\Categorie;
use App\Models\Exemplaire;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Livre extends Model
{
    use HasFactory;

    protected $fillable = [
        'cote',
        'isbn',
        'titre',
        'editeur',
        'annee',
        'categorie_id',
    ];

    public function categorie()
    {
        return $this->belongsTo(Categorie::class, 'categorie_id');
    }

    public function auteurs(): BelongsToMany
    {
        return $this->belongsToMany(Auteur::class, 'livre_auteur');
    }

    public function exemplaires()
    {
        return $this->hasMany(Exemplaire::class);
    }
}
