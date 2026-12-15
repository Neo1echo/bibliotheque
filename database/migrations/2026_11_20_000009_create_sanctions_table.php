<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Table sanctions : avertissements et exclusions (RM9 à RM13).
 * L'index unique (emprunt_id, type) empêche de sanctionner deux fois le même emprunt.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanctions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adherent_id')->constrained('adherents')->restrictOnDelete();
            $table->foreignId('emprunt_id')->nullable()->constrained('emprunts')->nullOnDelete();
            $table->enum('type', ['avertissement', 'exclusion']);
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->string('motif', 255);
            $table->boolean('levee')->default(false);
            $table->foreignId('levee_par')->nullable()->constrained('users')->restrictOnDelete();
            $table->dateTime('date_levee')->nullable();
            $table->string('motif_levee', 255)->nullable();
            $table->timestamps();
            $table->unique(['emprunt_id', 'type']);
            $table->index(['adherent_id', 'type', 'levee']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanctions');
    }
};
