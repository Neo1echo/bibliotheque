<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('cote')->unique();
            $table->string('isbn')->nullable()->unique();
            $table->string('titre');
            $table->string('editeur')->nullable();
            $table->integer('annee')->nullable();
            $table->foreignId('categorie_id')->constrained();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
