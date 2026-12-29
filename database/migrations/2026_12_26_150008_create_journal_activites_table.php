<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('journal_activites', function (Blueprint $table) {
            $table->id();
            $table->string('action');
            $table->string('table_cible')->nullable();
            $table->integer('cible_id')->nullable();
            $table->text('details')->nullable();
            $table->string('adresse_ip')->nullable();
            $table->timestamp('created_at')->nullable();
            $table->foreignId('user_id')->nullable()->constrained();
            $table->foreignId('adherent_id')->nullable()->constrained();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('journal_activites');
    }
};
