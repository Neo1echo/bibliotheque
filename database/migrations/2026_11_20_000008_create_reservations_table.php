<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Table reservations : file d'attente par livre (RM7, RM8, RM16, F-RES-05). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adherent_id')->constrained('adherents')->restrictOnDelete();
            $table->foreignId('livre_id')->constrained('livres')->restrictOnDelete();
            $table->foreignId('exemplaire_id')->nullable()->constrained('exemplaires')->nullOnDelete();
            $table->dateTime('date_reservation');
            $table->unsignedInteger('rang');
            $table->enum('statut', ['en_attente', 'notifiee', 'honoree', 'annulee', 'expiree'])->default('en_attente');
            $table->dateTime('date_notification')->nullable();
            $table->dateTime('date_limite_retrait')->nullable();
            $table->timestamps();
            $table->index(['adherent_id', 'livre_id', 'statut']);
            $table->index(['livre_id', 'statut', 'rang']);
            $table->index(['statut', 'date_limite_retrait']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
