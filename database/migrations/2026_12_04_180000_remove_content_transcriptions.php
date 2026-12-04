<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('transcriptions_contenus');
    }

    public function down(): void
    {
        Schema::create('transcriptions_contenus', function (Blueprint $table): void {
            $table->id('id_transcription');
            $table->unsignedBigInteger('id_contenu');
            $table->unsignedBigInteger('id_langue');
            $table->string('mode', 12);
            $table->longText('texte')->nullable();
            $table->string('chemin_audio')->nullable();
            $table->timestamps();
            $table->unique(['id_contenu', 'id_langue', 'mode'], 'transcription_contenu_langue_mode_unique');
            $table->foreign('id_contenu')->references('id_contenu')->on('contenus')->cascadeOnDelete();
            $table->foreign('id_langue')->references('id_langue')->on('langues')->cascadeOnDelete();
        });
    }
};
