<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

// Un adhérent peut aussi se connecter : il hérite de Authenticatable, comme User
class Adherent extends Authenticatable
{
    protected $hidden = ['password'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'doit_changer_mdp' => 'boolean',
            'date_adhesion' => 'date',
        ];
    }

    public function emprunts()
    {
        return $this->hasMany(Emprunt::class);
    }

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }

    public function sanctions()
    {
        return $this->hasMany(Sanction::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function nomComplet()
    {
        return $this->prenom . ' ' . $this->nom;
    }

    // L'exclusion en cours, ou null. Sans date de fin, elle dure jusqu'au retour du livre.
    public function exclusionEnCours()
    {
        return $this->sanctions()
            ->where('type', 'exclusion')
            ->where('levee', false)
            ->where(function ($requete) {
                $requete->whereNull('date_fin')->orWhereDate('date_fin', '>=', today());
            })
            ->first();
    }

    // RM1 et RM12 : pourquoi l'adhérent ne peut rien demander ? null = tout va bien
    public function motifBlocage()
    {
        if ($this->statut !== 'actif') {
            return "L'adhérent n'est pas actif.";
        }

        $exclusion = $this->exclusionEnCours();

        if ($exclusion && $exclusion->date_fin) {
            return "L'adhérent est exclu jusqu'au " . $exclusion->date_fin->format('d/m/Y') . '.';
        }

        if ($exclusion) {
            return "L'adhérent est exclu : il doit d'abord rendre le livre en retard.";
        }

        return null;
    }
}
