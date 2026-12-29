<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('exemplaires', function (Blueprint $table) {
            $table->id();
            $table->string('code_barre')->unique();
            $table->string('etat')->default('bon'); // neuf, bon, abime
            $table->string('statut')->default('disponible'); // disponible, emprunte, reserve, perdu
            $table->foreignId('livre_id')->constrained();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('exemplaires');
    }
};
