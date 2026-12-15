<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/** Table parametres : règles paramétrables (D8) ; valeurs entières bornées (SEC-16). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('parametres', function (Blueprint $table) {
            $table->string('cle', 60)->primary();
            $table->integer('valeur');
            $table->timestamp('updated_at')->nullable();
        });

        $now = now();
        DB::table('parametres')->insert([
            ['cle' => 'max_emprunts',             'valeur' => 3,  'updated_at' => $now],
            ['cle' => 'delai_retrait_heures',     'valeur' => 48, 'updated_at' => $now],
            ['cle' => 'seuil_retard_leger_jours', 'valeur' => 7,  'updated_at' => $now],
            ['cle' => 'duree_exclusion_jours',    'valeur' => 15, 'updated_at' => $now],
            ['cle' => 'nb_prolongations',         'valeur' => 1,  'updated_at' => $now],
            ['cle' => 'duree_prolongation_jours', 'valeur' => 14, 'updated_at' => $now],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('parametres');
    }
};
