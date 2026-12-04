<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('parcours_culturels')) {
            Schema::create('parcours_culturels', function (Blueprint $table) {
                $table->id('id_parcours');
                $table->foreignId('id_region')->constrained('regions', 'id_region')->cascadeOnDelete();
                $table->foreignId('id_createur')->nullable()->constrained('utilisateurs', 'id_utilisateur')->nullOnDelete();
                $table->string('titre', 180);
                $table->string('slug')->unique();
                $table->string('accroche', 280)->nullable();
                $table->text('description');
                $table->unsignedSmallInteger('duree_minutes')->default(480);
                $table->string('point_depart', 180)->nullable();
                $table->text('conseils_pratiques')->nullable();
                $table->string('statut', 20)->default('brouillon')->index();
                $table->timestamp('date_publication')->nullable();
                $table->timestamps();
                $table->index(['id_region', 'statut']);
            });
        }

        if (!Schema::hasTable('etapes_parcours')) {
            Schema::create('etapes_parcours', function (Blueprint $table) {
                $table->id('id_etape');
                $table->foreignId('id_parcours')->constrained('parcours_culturels', 'id_parcours')->cascadeOnDelete();
                $table->unsignedSmallInteger('ordre');
                $table->string('categorie', 30)->default('visite');
                $table->string('titre', 180);
                $table->string('lieu', 180);
                $table->time('heure_debut')->nullable();
                $table->unsignedSmallInteger('duree_minutes')->default(60);
                $table->string('adresse', 255)->nullable();
                $table->text('description');
                $table->decimal('latitude', 10, 7)->nullable();
                $table->decimal('longitude', 10, 7)->nullable();
                $table->text('url_carte')->nullable();
                $table->foreignId('id_contenu')->nullable()->constrained('contenus', 'id_contenu')->nullOnDelete();
                $table->timestamps();
                $table->unique(['id_parcours', 'ordre']);
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('etapes_parcours');
        Schema::dropIfExists('parcours_culturels');
    }
};
