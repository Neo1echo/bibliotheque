<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Process;

/**
 * SEC-23 : sauvegarde quotidienne de la base, hors du dossier public (storage/app/sauvegardes).
 * Sous MySQL, utilise mysqldump ; le mot de passe passe par une variable d'environnement, pas par la ligne de commande.
 */
class SauvegarderBase extends Command
{
    protected $signature = 'bibliotheque:sauvegarder {--garder=14 : nombre de sauvegardes conservées}';

    protected $description = 'Sauvegarde la base de données dans storage/app/sauvegardes';

    public function handle(): int
    {
        $dossier = storage_path('app/sauvegardes');
        File::ensureDirectoryExists($dossier);
        $c = config('database.connections.'.config('database.default'));
        $horodatage = now()->format('Ymd_His');

        if ($c['driver'] === 'mysql') {
            $fichier = "$dossier/bibliotheque_$horodatage.sql";
            $r = Process::env(['MYSQL_PWD' => (string) $c['password']])->run([
                'mysqldump', '--single-transaction', '--routines', '--triggers',
                '-h', $c['host'], '-P', (string) $c['port'], '-u', $c['username'], $c['database'], '--result-file='.$fichier,
            ]);
            if (! $r->successful()) {
                $this->error('Échec de mysqldump : '.$r->errorOutput());

                return self::FAILURE;
            }
        } elseif ($c['driver'] === 'sqlite') {
            $fichier = "$dossier/bibliotheque_$horodatage.sqlite";
            File::copy($c['database'], $fichier);
        } else {
            $this->error('SGBD non pris en charge.');

            return self::FAILURE;
        }

        // Rotation : on ne garde que les N dernières sauvegardes
        collect(File::files($dossier))->sortByDesc(fn ($f) => $f->getMTime())->slice((int) $this->option('garder'))
            ->each(fn ($f) => File::delete($f->getPathname()));
        $this->info("Sauvegarde créée : $fichier");

        return self::SUCCESS;
    }
}
