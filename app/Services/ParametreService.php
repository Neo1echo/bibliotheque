<?php

namespace App\Services;

use App\Models\Parametre;
use InvalidArgumentException;

/**
 * Lecture et modification des règles paramétrables (D8, F-PAR-01, SEC-16).
 */
class ParametreService
{
    /** clé => [défaut, min, max, libellé, règle] (section 11.2 du cahier des charges) */
    public const DEFINITIONS = [
        'max_emprunts' => [3, 1, 10, 'Nombre maximum d’emprunts simultanés', 'RM2'],
        'delai_retrait_heures' => [48, 1, 168, 'Délai de retrait d’une réservation (heures)', 'RM8'],
        'seuil_retard_leger_jours' => [7, 1, 30, 'Seuil du retard léger (jours)', 'RM9, RM10'],
        'duree_exclusion_jours' => [15, 1, 365, 'Durée de l’exclusion (jours)', 'RM10, RM11'],
        'nb_prolongations' => [1, 0, 3, 'Nombre de prolongations autorisées', 'RM6'],
        'duree_prolongation_jours' => [14, 1, 30, 'Durée d’une prolongation (jours)', 'RM6'],
    ];

    private array $cache = [];

    public function __construct(private JournalService $journal)
    {
    }

    public function lire(string $cle): int
    {
        if (! array_key_exists($cle, self::DEFINITIONS)) {
            throw new InvalidArgumentException("Paramètre inconnu : $cle");
        }
        if (! array_key_exists($cle, $this->cache)) {
            $p = Parametre::find($cle);
            $this->cache[$cle] = $p ? (int) $p->valeur : self::DEFINITIONS[$cle][0];
        }

        return $this->cache[$cle];
    }

    public function tous(): array
    {
        $valeurs = [];
        foreach (array_keys(self::DEFINITIONS) as $cle) {
            $valeurs[$cle] = $this->lire($cle);
        }

        return $valeurs;
    }

    public function modifier(string $cle, int $valeur): void
    {
        [, $min, $max] = self::DEFINITIONS[$cle] ?? throw new InvalidArgumentException("Paramètre inconnu : $cle");
        if ($valeur < $min || $valeur > $max) {
            throw new InvalidArgumentException("La valeur de $cle doit être comprise entre $min et $max.");
        }
        $ancienne = $this->lire($cle);
        if ($ancienne === $valeur) {
            return;
        }
        Parametre::updateOrCreate(['cle' => $cle], ['valeur' => $valeur]);
        $this->cache[$cle] = $valeur;
        $this->journal->enregistrer('modification_parametre', 'parametres', null, "$cle : $ancienne → $valeur");
    }

    public function viderCache(): void
    {
        $this->cache = [];
    }
}
