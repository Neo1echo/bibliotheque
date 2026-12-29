<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Parametre extends Model
{
    // La clé primaire est un texte (cle), pas un numéro
    protected $primaryKey = 'cle';
    protected $keyType = 'string';
    public $incrementing = false;

    // La table a updated_at mais pas created_at
    const CREATED_AT = null;

    // Ce que chaque paramètre veut dire
    const LIBELLES = [
        'max_emprunts' => "Nombre maximum d'emprunts en même temps",
        'delai_retrait_heures' => "Délai pour retirer un livre réservé (heures)",
        'seuil_retard_jours' => "Retard léger : jusqu'à combien de jours ?",
        'duree_exclusion_jours' => "Durée d'une exclusion (jours)",
        'nombre_prolongations' => 'Nombre de prolongations autorisées',
        'duree_prolongation_jours' => "Durée d'une prolongation (jours)",
    ];

    public function libelle()
    {
        return self::LIBELLES[$this->cle] ?? $this->cle;
    }

    // Lire une règle : Parametre::valeur('max_emprunts')
    public static function valeur($cle)
    {
        return (int) Parametre::findOrFail($cle)->valeur;
    }
}
