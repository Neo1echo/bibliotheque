<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Livre extends Model
{
    public function auteurs()
    {
        return $this->belongsToMany(Auteur::class, 'livre_auteur');
    }

    public function categorie()
    {
        return $this->belongsTo(Categorie::class);
    }

    public function exemplaires()
    {
        return $this->hasMany(Exemplaire::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    // Les auteurs sur une seule ligne : "Victor Hugo, Molière"
    public function nomsAuteurs()
    {
        return $this->auteurs->pluck('nom')->join(', ');
    }

    public function nbDisponibles()
    {
        return $this->exemplaires->where('statut', 'disponible')->count();
    }

    // Chercher par titre, cote, ISBN, auteur ou catégorie
    public static function rechercher($mot)
    {
        return Livre::with('auteurs', 'categorie', 'exemplaires')
            ->where(function ($requete) use ($mot) {
                $requete->where('titre', 'like', "%$mot%")
                    ->orWhere('cote', 'like', "%$mot%")
                    ->orWhere('isbn', 'like', "%$mot%")
                    ->orWhereRelation('auteurs', 'nom', 'like', "%$mot%")
                    ->orWhereRelation('categorie', 'nom', 'like', "%$mot%");
            })
            ->orderBy('titre')
            ->get();
    }
}
