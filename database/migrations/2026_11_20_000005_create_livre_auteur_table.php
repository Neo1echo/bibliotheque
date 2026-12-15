<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Table pivot livre_auteur : association n,n ÉCRIRE ; cascade sur la liaison seulement. */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livre_auteur', function (Blueprint $table) {
            $table->foreignId('livre_id')->constrained('livres')->cascadeOnDelete();
            $table->foreignId('auteur_id')->constrained('auteurs')->cascadeOnDelete();
            $table->primary(['livre_id', 'auteur_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livre_auteur');
    }
};
