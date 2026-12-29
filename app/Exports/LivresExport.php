<?php

namespace App\Exports;

use App\Models\Livre;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class LivresExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    // Les livres à écrire
    public function collection(): Collection
    {
        return Livre::with('auteurs', 'categorie')->orderBy('titre')->get();
    }

    // La première ligne
    public function headings(): array
    {
        return ['Cote', 'ISBN', 'Titre', 'Auteurs', 'Catégorie', 'Éditeur', 'Année'];
    }

    // Une ligne par livre
    public function map($livre): array
    {
        return [
            $livre->cote,
            $livre->isbn,
            $livre->titre,
            $livre->nomsAuteurs(),
            $livre->categorie->nom,
            $livre->editeur,
            $livre->annee,
        ];
    }

    // La première ligne en gras
    public function styles(Worksheet $sheet): ?array
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}
