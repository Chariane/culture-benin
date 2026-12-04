<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('langues')) {
            foreach ([
                ['nom_langue' => 'Aja', 'code_langue' => 'AJA'],
                ['nom_langue' => 'Ewe', 'code_langue' => 'EE'],
                ['nom_langue' => 'Ditammari', 'code_langue' => 'TBZ'],
                ['nom_langue' => 'Fulfulde', 'code_langue' => 'FF'],
                ['nom_langue' => 'Hausa', 'code_langue' => 'HA'],
                ['nom_langue' => 'Mahi', 'code_langue' => 'MHI'],
                ['nom_langue' => 'Waama', 'code_langue' => 'WAM'],
                ['nom_langue' => 'Yom', 'code_langue' => 'YOM'],
            ] as $language) {
                if (! DB::table('langues')->where('code_langue', $language['code_langue'])->exists()) {
                    DB::table('langues')->insert($language + ['created_at' => now(), 'updated_at' => now()]);
                }
            }
        }

        if (! Schema::hasTable('auteur_langues')) {
            Schema::create('auteur_langues', function (Blueprint $table): void {
                $table->unsignedBigInteger('id_utilisateur');
                $table->unsignedBigInteger('id_langue');
                $table->timestamps();
                $table->primary(['id_utilisateur', 'id_langue']);
                $table->foreign('id_utilisateur')->references('id_utilisateur')->on('utilisateurs')->cascadeOnDelete();
                $table->foreign('id_langue')->references('id_langue')->on('langues')->cascadeOnDelete();
            });

        }

        // The roles table uses Laravel's default `id` primary key.
        // Keep this outside the create guard so a partially completed prior run
        // can be safely retried and existing author languages are still copied.
        if (Schema::hasTable('auteur_langues')
            && Schema::hasTable('utilisateurs')
            && Schema::hasTable('roles')
            && Schema::hasColumn('utilisateurs', 'id_langue')) {
            DB::table('utilisateurs')->join('roles', 'roles.id', '=', 'utilisateurs.id_role')
                ->where('roles.nom', 'Auteur')->whereNotNull('utilisateurs.id_langue')
                ->orderBy('utilisateurs.id_utilisateur')
                ->get(['utilisateurs.id_utilisateur', 'utilisateurs.id_langue'])
                ->each(fn ($row) => DB::table('auteur_langues')->insertOrIgnore([
                    'id_utilisateur' => $row->id_utilisateur,
                    'id_langue' => $row->id_langue,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]));
        }

        if (! Schema::hasTable('transcriptions_contenus')) {
            Schema::create('transcriptions_contenus', function (Blueprint $table): void {
                $table->id('id_transcription');
                $table->unsignedBigInteger('id_contenu');
                $table->unsignedBigInteger('id_langue');
                $table->string('mode', 12); // ecrite ou orale
                $table->longText('texte')->nullable();
                $table->string('chemin_audio')->nullable();
                $table->timestamps();
                $table->unique(['id_contenu', 'id_langue', 'mode'], 'transcription_contenu_langue_mode_unique');
                $table->foreign('id_contenu')->references('id_contenu')->on('contenus')->cascadeOnDelete();
                $table->foreign('id_langue')->references('id_langue')->on('langues')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transcriptions_contenus');
        Schema::dropIfExists('auteur_langues');
    }
};
