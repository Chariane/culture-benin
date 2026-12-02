<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('proverbes', function (Blueprint $table) {
            $table->id('id_proverbe');
            $table->foreignId('id_langue')->constrained('langues', 'id_langue')->cascadeOnDelete();
            $table->foreignId('id_region')->nullable()->constrained('regions', 'id_region')->nullOnDelete();
            $table->text('texte');
            $table->text('traduction');
            $table->text('explication')->nullable();
            $table->boolean('publie')->default(true);
            $table->unsignedInteger('ordre')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('proverbes');
    }
};
