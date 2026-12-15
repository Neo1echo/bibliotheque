<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table emprunts : la restitution est une mise à jour de la ligne (D5).
 * Le retard n'est pas stocké : il est calculé à partir de date_retour_prevue (F-PRT-07).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adherent_id')->constrained('adherents')->restrictOnDelete();
            $table->foreignId('exemplaire_id')->constrained('exemplaires')->restrictOnDelete();
            $table->enum('type', ['guichet', 'reservation'])->default('guichet');
            $table->dateTime('date_emprunt');
            $table->date('date_retour_prevue');
            $table->dateTime('date_retour_effective')->nullable();
            $table->unsignedTinyInteger('nb_prolongations')->default(0);
            $table->enum('statut', ['en_cours', 'rendu', 'perdu'])->default('en_cours');
            $table->foreignId('pret_par')->constrained('users')->restrictOnDelete();
            $table->foreignId('retour_par')->nullable()->constrained('users')->restrictOnDelete();
            $table->timestamps();
            $table->index(['adherent_id', 'statut']);
            $table->index(['statut', 'date_retour_prevue']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
