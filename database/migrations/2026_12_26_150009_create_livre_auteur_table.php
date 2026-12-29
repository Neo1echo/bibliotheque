<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('livre_auteur', function (Blueprint $table) {
            $table->foreignId('livre_id')->constrained()->cascadeOnDelete();
            $table->foreignId('auteur_id')->constrained();
            $table->primary(['livre_id', 'auteur_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('livre_auteur');
    }
};
