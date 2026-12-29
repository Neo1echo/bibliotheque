<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithCustomCsvSettings;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class EmpruntsExport implements FromCollection, WithHeadings, WithMapping, WithCustomCsvSettings
{
    private $emprunts;

    public function __construct($emprunts)
    {
        $this->emprunts = $emprunts;
    }

    public function collection(): Collection
    {
        return $this->emprunts;
    }

    public function headings(): array
    {
        return ['Date', 'N° adhérent', 'Adhérent', 'Livre', 'Catégorie', 'Exemplaire', 'Retour prévu', 'Retour effectif', 'Statut', 'Jours de retard', 'Sanctions'];
    }

    public function map($emprunt): array
    {
        return [
            $emprunt->date_emprunt->format('d/m/Y'),
            $emprunt->adherent->numero_adherent,
            $emprunt->adherent->nomComplet(),
            $emprunt->exemplaire->livre->titre,
            $emprunt->exemplaire->livre->categorie->nom,
            $emprunt->exemplaire->code_barre,
            $emprunt->date_retour_prevue->format('d/m/Y'),
            $emprunt->date_retour_effective ? $emprunt->date_retour_effective->format('d/m/Y') : '',
            $emprunt->statut,
            (string) $emprunt->joursRetard(),
            $emprunt->sanctions->pluck('type')->join(', '),
        ];
    }

    // Point-virgule et accents corrects dans Excel en français
    public function getCsvSettings(): array
    {
        return [
            'delimiter' => ';',
            'use_bom' => true,
        ];
    }
}
