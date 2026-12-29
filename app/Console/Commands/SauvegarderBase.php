<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;

class SauvegarderBase extends Command
{
    protected $signature = 'bibliotheque:sauvegarder';
    protected $description = 'Copier la base SQLite dans storage/app/sauvegardes';

    public function handle()
    {
        $dossier = storage_path('app/sauvegardes');
        File::ensureDirectoryExists($dossier);

        $fichier = $dossier . '/bibliotheque_' . now()->format('Y-m-d_His') . '.sqlite';

        // VACUUM INTO écrit une copie complète de la base SQLite
        DB::statement('VACUUM INTO ?', [$fichier]);

        $this->info("Sauvegarde créée : $fichier");
    }
}
