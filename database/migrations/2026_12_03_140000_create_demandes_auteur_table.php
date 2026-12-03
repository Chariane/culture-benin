<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('demandes_auteur', function (Blueprint $table) {
            $table->id('id_demande_auteur');
            $table->foreignId('id_utilisateur')->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
            $table->string('email_contact');
            $table->string('telephone', 40)->nullable();
            $table->string('profession', 160)->nullable();
            $table->string('ville', 120)->nullable();
            $table->json('domaines');
            $table->text('presentation');
            $table->text('motivation');
            $table->text('experience')->nullable();
            $table->json('liens_portfolio')->nullable();
            $table->boolean('consentement')->default(false);
            $table->string('statut', 20)->default('pending');
            $table->text('motif_decision')->nullable();
            $table->foreignId('id_decideur')->nullable()->constrained('utilisateurs', 'id_utilisateur')->nullOnDelete();
            $table->timestamp('date_decision')->nullable();
            $table->timestamps();

            $table->index(['statut', 'created_at']);
            $table->index(['id_utilisateur', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('demandes_auteur');
    }
};
