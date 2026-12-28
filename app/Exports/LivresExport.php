<?php

namespace App\Exports;

use App\Models\Livre;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;


class LivresExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    public function map($livre): array
{
    return [
        $livre->id,
        $livre->titre,
        $livre->auteur->nom,
        $livre->categorie->nom,
    ];
}
    public function collection(): Collection
    {
        return Livre::all();
    }
    public function headings(): array
    {
    return ['ID', 'Titre', 'Auteur', 'Catégorie'];
    }
    public function styles(Worksheet $sheet): ?array
{
    return [
        1 => ['font' => ['bold' => true]],
    ];
}
    
}
