<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservations', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_reservation');
            $table->integer('rang');
            $table->string('statut')->default('en_attente'); // en_attente, notifiee, honoree, annulee, expiree
            $table->dateTime('date_notification')->nullable();
            $table->dateTime('date_limite_retrait')->nullable();
            $table->foreignId('adherent_id')->constrained();
            $table->foreignId('livre_id')->constrained();
            $table->foreignId('exemplaire_id')->nullable()->constrained();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservations');
    }
};
