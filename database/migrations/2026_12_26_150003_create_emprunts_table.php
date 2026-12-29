<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('emprunts', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('guichet'); // guichet, reservation
            $table->dateTime('date_emprunt');
            $table->date('date_retour_prevue');
            $table->dateTime('date_retour_effective')->nullable();
            $table->integer('nb_prolongations')->default(0);
            $table->string('statut')->default('en_cours'); // en_cours, rendu, perdu
            $table->foreignId('adherent_id')->constrained();
            $table->foreignId('exemplaire_id')->constrained();
            $table->foreignId('pret_par')->constrained('users');
            $table->foreignId('retour_par')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('emprunts');
    }
};
