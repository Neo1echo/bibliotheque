<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Membre du personnel (garde "personnel", SEC-01).
 */
class User extends Authenticatable
{
    public const ADMIN = 'administrateur';
    public const BIBLIOTHECAIRE = 'bibliothecaire';

    /** La colonne du mot de passe s'appelle mot_de_passe (section 11.2). */
    protected $authPasswordName = 'mot_de_passe';

    /** Pas d'option « se souvenir de moi » (SEC-06). */
    protected $rememberTokenName = '';

    /** SEC-14 : role, actif, doit_changer_mdp et mot_de_passe ne viennent jamais d'un formulaire de profil. */
    protected $fillable = ['nom', 'email'];

    protected $hidden = ['mot_de_passe'];

    protected function casts(): array
    {
        return [
            'actif' => 'boolean',
            'doit_changer_mdp' => 'boolean',
        ];
    }

    public function estAdministrateur(): bool
    {
        return $this->role === self::ADMIN;
    }

    public function estActif(): bool
    {
        return (bool) $this->actif;
    }

    public function nomAffiche(): string
    {
        return $this->nom;
    }

    public function empruntsEnregistres(): HasMany
    {
        return $this->hasMany(Emprunt::class, 'pret_par');
    }
}
