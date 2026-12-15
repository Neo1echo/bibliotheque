<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Table exemplaires : copies physiques (D4) ; statut géré par le système (RM5, RM11, RM16). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exemplaires', function (Blueprint $table) {
            $table->id();
            $table->foreignId('livre_id')->constrained('livres')->restrictOnDelete();
            $table->string('code_barre', 50)->unique();
            $table->enum('etat', ['neuf', 'bon', 'abime'])->default('bon');
            $table->enum('statut', ['disponible', 'emprunte', 'reserve', 'perdu'])->default('disponible');
            $table->timestamps();
            $table->index(['livre_id', 'statut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exemplaires');
    }
};
