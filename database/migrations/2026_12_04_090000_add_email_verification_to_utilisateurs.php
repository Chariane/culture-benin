<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('utilisateurs') && ! Schema::hasColumn('utilisateurs', 'email_verified_at')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                $table->timestamp('email_verified_at')->nullable();
            });
        }

        // Les comptes présents avant l'activation de la vérification sont
        // considérés comme déjà vérifiés et actifs. Les nouvelles inscriptions
        // créées après cette migration devront saisir leur code e-mail.
        if (Schema::hasTable('utilisateurs') && Schema::hasColumn('utilisateurs', 'email_verified_at')) {
            DB::table('utilisateurs')->whereNull('email_verified_at')->update([
                'email_verified_at' => now(),
                'statut' => 'actif',
            ]);
        }

        if (Schema::hasTable('utilisateurs') && ! Schema::hasTable('email_verification_codes')) {
            Schema::create('email_verification_codes', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('id_utilisateur')->unique();
                $table->string('code_hash');
                $table->timestamp('expires_at');
                $table->timestamp('sent_at');
                $table->unsignedTinyInteger('attempts')->default(0);
                $table->boolean('activates_account')->default(false);
                $table->timestamps();

                $table->foreign('id_utilisateur')
                    ->references('id_utilisateur')->on('utilisateurs')->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('email_verification_codes');

        if (Schema::hasTable('utilisateurs') && Schema::hasColumn('utilisateurs', 'email_verified_at')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                $table->dropColumn('email_verified_at');
            });
        }
    }
};
