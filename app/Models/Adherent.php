<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;

/**
 * Adhérent (garde "adherent", D7). L'exclusion est déduite de la table sanctions (D18).
 */
class Adherent extends Authenticatable
{
    protected $authPasswordName = 'mot_de_passe';

    protected $rememberTokenName = '';

    /** SEC-14 : statut, mot_de_passe et doit_changer_mdp ne sont jamais remplis en masse. */
    protected $fillable = ['numero_adherent', 'nom', 'prenom', 'email', 'telephone', 'adresse', 'date_adhesion'];

    protected $hidden = ['mot_de_passe'];

    protected function casts(): array
    {
        return [
            'date_adhesion' => 'date',
            'doit_changer_mdp' => 'boolean',
        ];
    }

    public function emprunts(): HasMany
    {
        return $this->hasMany(Emprunt::class);
    }

    public function reservations(): HasMany
    {
        return $this->hasMany(Reservation::class);
    }

    public function sanctions(): HasMany
    {
        return $this->hasMany(Sanction::class);
    }

    public function notifications(): HasMany
    {
        return $this->hasMany(Notification::class);
    }

    public function empruntsEnCours(): HasMany
    {
        return $this->emprunts()->where('statut', Emprunt::EN_COURS);
    }

    public function estActif(): bool
    {
        return $this->statut === 'actif';
    }

    /** D18 : exclusion non levée dont la date de fin est vide ou >= aujourd'hui. */
    public function exclusionEnCours(): ?Sanction
    {
        return $this->sanctions()->actives()->where('type', Sanction::EXCLUSION)->orderByDesc('date_fin')->first();
    }

    public function estExclu(): bool
    {
        return $this->exclusionEnCours() !== null;
    }

    /** RM1 + RM12 */
    public function peutEmprunter(): bool
    {
        return $this->estActif() && ! $this->estExclu();
    }

    public function peutReserver(): bool
    {
        return $this->peutEmprunter();
    }

    public function nomComplet(): string
    {
        return $this->prenom.' '.$this->nom;
    }

    public function nomAffiche(): string
    {
        return $this->nomComplet();
    }

    public function aUnCompteEnLigne(): bool
    {
        return $this->email !== null && $this->mot_de_passe !== null;
    }

    /** Adhérents exclus à la date du jour (requête équivalente à la vue v_adherents_exclus). */
    public function scopeExclus(Builder $q): Builder
    {
        return $q->whereHas('sanctions', fn ($s) => $s->actives()->where('type', Sanction::EXCLUSION));
    }

    public function scopeNonExclus(Builder $q): Builder
    {
        return $q->whereDoesntHave('sanctions', fn ($s) => $s->actives()->where('type', Sanction::EXCLUSION));
    }
}
