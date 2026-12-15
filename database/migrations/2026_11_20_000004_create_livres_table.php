<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/** Table livres : notices bibliographiques ; la cote est la clé métier (D11). */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livres', function (Blueprint $table) {
            $table->id();
            $table->string('cote', 30)->unique();
            $table->string('isbn', 20)->nullable()->unique();
            $table->string('titre', 255)->index();
            $table->string('editeur', 150)->nullable();
            $table->unsignedSmallInteger('annee')->nullable();
            $table->foreignId('categorie_id')->constrained('categories')->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livres');
    }
};
