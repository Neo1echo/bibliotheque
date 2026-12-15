<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table adherents : lecteurs inscrits (étudiants et enseignants).
 * E-mail et mot de passe sont NULL tant que le compte en ligne n'est pas créé (D7, F-AUTH-08).
 * L'exclusion n'est pas stockée ici : elle est déduite de la table sanctions (D18).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adherents', function (Blueprint $table) {
            $table->id();
            $table->string('numero_adherent', 30)->unique();
            $table->string('nom', 100);
            $table->string('prenom', 100);
            $table->string('email', 150)->nullable()->unique();
            $table->string('mot_de_passe', 255)->nullable();
            $table->boolean('doit_changer_mdp')->default(true);
            $table->string('telephone', 20)->nullable();
            $table->string('adresse', 255)->nullable();
            $table->date('date_adhesion');
            $table->enum('statut', ['actif', 'desactive'])->default('actif');
            $table->timestamps();
            $table->index(['nom', 'prenom']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adherents');
    }
};
