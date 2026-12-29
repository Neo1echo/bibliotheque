<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('adherents', function (Blueprint $table) {
            $table->id();
            $table->string('numero_adherent')->unique();
            $table->string('nom');
            $table->string('prenom');
            $table->string('email')->nullable()->unique();
            $table->string('password')->nullable();
            $table->boolean('doit_changer_mdp')->default(true);
            $table->string('telephone')->nullable();
            $table->string('adresse')->nullable();
            $table->date('date_adhesion');
            $table->string('statut')->default('actif'); // actif, desactive
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('adherents');
    }
};
