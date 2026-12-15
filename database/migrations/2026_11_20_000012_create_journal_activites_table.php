<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Table journal_activites : journal en écriture seule (RM17, D15). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_activites', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('adherent_id')->nullable()->constrained('adherents')->nullOnDelete();
            $table->string('action', 50)->index();
            $table->string('table_cible', 50)->nullable();
            $table->unsignedBigInteger('cible_id')->nullable();
            $table->text('details')->nullable();
            $table->string('adresse_ip', 45)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_activites');
    }
};
