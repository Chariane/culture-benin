<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('versements')) {
            return;
        }

        Schema::table('versements', function (Blueprint $table) {
            if (!Schema::hasColumn('versements', 'statut')) {
                $table->string('statut', 24)->default('sent');
            }
            if (!Schema::hasColumn('versements', 'fedapay_payout_id')) {
                $table->string('fedapay_payout_id', 80)->nullable()->unique();
            }
            if (!Schema::hasColumn('versements', 'fedapay_statut')) {
                $table->string('fedapay_statut', 40)->nullable();
            }
            if (!Schema::hasColumn('versements', 'telephone_destinataire')) {
                $table->string('telephone_destinataire', 30)->nullable();
            }
            if (!Schema::hasColumn('versements', 'mode_fedapay')) {
                $table->string('mode_fedapay', 30)->nullable();
            }
            if (!Schema::hasColumn('versements', 'date_demande')) {
                $table->timestamp('date_demande')->nullable();
            }
            if (!Schema::hasColumn('versements', 'date_traitement')) {
                $table->timestamp('date_traitement')->nullable();
            }
            if (!Schema::hasColumn('versements', 'erreur_fedapay')) {
                $table->text('erreur_fedapay')->nullable();
            }
        });

        Schema::table('versements', function (Blueprint $table) {
            $table->timestamp('date_versement')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('versements')) {
            return;
        }

        Schema::table('versements', function (Blueprint $table) {
            $columns = ['statut', 'fedapay_payout_id', 'fedapay_statut', 'telephone_destinataire', 'mode_fedapay', 'date_demande', 'date_traitement', 'erreur_fedapay'];
            foreach ($columns as $column) {
                if (Schema::hasColumn('versements', $column)) {
                    $table->dropColumn($column);
                }
            }
            $table->timestamp('date_versement')->nullable(false)->change();
        });
    }
};
