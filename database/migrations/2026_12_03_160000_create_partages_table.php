<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('partages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('id_contenu');
            $table->unsignedBigInteger('id_utilisateur')->nullable();
            $table->timestamps();

            $table->foreign('id_contenu')->references('id_contenu')->on('contenus')->cascadeOnDelete();
            $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->nullOnDelete();
            $table->index(['id_contenu', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('partages');
    }
};
