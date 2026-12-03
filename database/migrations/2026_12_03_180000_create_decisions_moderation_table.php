<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('decisions_moderation', function (Blueprint $table) {
            $table->id('id_decision');
            $table->unsignedBigInteger('id_contenu')->nullable();
            $table->unsignedBigInteger('id_moderateur');
            $table->string('statut_precedent', 40)->nullable();
            $table->string('statut_decision', 40);
            $table->text('note')->nullable();
            $table->timestamp('date_decision');
            $table->timestamps();

            $table->foreign('id_contenu')->references('id_contenu')->on('contenus')->nullOnDelete();
            $table->foreign('id_moderateur')->references('id_utilisateur')->on('utilisateurs')->cascadeOnDelete();
            $table->index(['id_moderateur', 'statut_decision', 'date_decision']);
        });

        DB::table('contenus')
            ->whereNotNull('id_moderateur')
            ->whereIn('statut', ['Bon', 'Médiocre'])
            ->select(['id_contenu', 'id_moderateur', 'statut', 'date_validation'])
            ->orderBy('id_contenu')
            ->chunk(250, function ($contenus) {
                foreach ($contenus as $contenu) {
                    DB::table('decisions_moderation')->insert([
                        'id_contenu' => $contenu->id_contenu,
                        'id_moderateur' => $contenu->id_moderateur,
                        'statut_precedent' => null,
                        'statut_decision' => $contenu->statut,
                        'date_decision' => $contenu->date_validation ?? now(),
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            });
    }

    public function down(): void
    {
        Schema::dropIfExists('decisions_moderation');
    }
};
