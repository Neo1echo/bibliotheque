<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Table notifications : messages affichés dans l'espace adhérent (D19, F-ESP-03). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('notifications', function (Blueprint $table) {
            $table->id();
            $table->foreignId('adherent_id')->constrained('adherents')->cascadeOnDelete();
            $table->enum('type', ['disponible', 'retard', 'exclusion', 'fin_exclusion']);
            $table->string('message', 255);
            $table->boolean('lue')->default(false);
            $table->timestamp('created_at')->useCurrent();
            $table->index(['adherent_id', 'lue']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('notifications');
    }
};
