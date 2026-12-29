<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sanctions', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // avertissement, exclusion
            $table->date('date_debut');
            $table->date('date_fin')->nullable();
            $table->string('motif');
            $table->boolean('levee')->default(false);
            $table->dateTime('date_levee')->nullable();
            $table->string('motif_levee')->nullable();
            $table->foreignId('adherent_id')->constrained();
            $table->foreignId('emprunt_id')->constrained();
            $table->foreignId('levee_par')->nullable()->constrained('users');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sanctions');
    }
};
