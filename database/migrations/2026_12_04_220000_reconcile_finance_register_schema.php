<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Reconcile the finance schema for databases where an earlier targeted
     * migration was recorded while its prerequisite table was absent.
     */
    public function up(): void
    {
        if (Schema::hasTable('paiements')) {
            Schema::table('paiements', function (Blueprint $table) {
                if (!Schema::hasColumn('paiements', 'id_auteur')) {
                    $table->unsignedBigInteger('id_auteur')->nullable();
                }
                if (!Schema::hasColumn('paiements', 'part_auteur')) {
                    $table->decimal('part_auteur', 12, 2)->nullable();
                }
                if (!Schema::hasColumn('paiements', 'part_plateforme')) {
                    $table->decimal('part_plateforme', 12, 2)->nullable();
                }
            });

            $paymentIndexes = collect(DB::select("SELECT indexname FROM pg_indexes WHERE tablename = 'paiements'"))
                ->pluck('indexname')->all();
            if (!in_array('paiements_id_auteur_statut_index', $paymentIndexes, true)) {
                Schema::table('paiements', fn (Blueprint $table) => $table->index(['id_auteur', 'statut']));
            }

            if (Schema::hasTable('contenus')
                && Schema::hasColumn('paiements', 'id_auteur')
                && Schema::hasColumn('paiements', 'part_auteur')
                && Schema::hasColumn('paiements', 'part_plateforme')) {
                $percentage = max(0, min(100, (float) env('AUTHOR_REVENUE_SHARE_PERCENTAGE', 40)));
                DB::table('paiements as p')
                    ->join('contenus as c', 'c.id_contenu', '=', 'p.id_contenu')
                    ->where('c.premium', true)
                    ->whereNull('p.id_auteur')
                    ->select(['p.id_paiement', 'p.montant', 'c.id_auteur'])
                    ->orderBy('p.id_paiement')
                    ->chunk(250, function ($sales) use ($percentage) {
                        foreach ($sales as $sale) {
                            $authorShare = round((float) $sale->montant * $percentage / 100, 2);
                            DB::table('paiements')->where('id_paiement', $sale->id_paiement)->update([
                                'id_auteur' => $sale->id_auteur,
                                'part_auteur' => $authorShare,
                                'part_plateforme' => round((float) $sale->montant - $authorShare, 2),
                            ]);
                        }
                    });
            }
        }

        if (!Schema::hasTable('versements')) {
            Schema::create('versements', function (Blueprint $table) {
                $table->id('id_versement');
                $table->unsignedBigInteger('id_destinataire');
                $table->string('role_destinataire', 30);
                $table->unsignedBigInteger('id_admin')->nullable();
                $table->decimal('montant', 12, 2);
                $table->string('devise', 8)->default('XOF');
                $table->string('methode', 100)->nullable();
                $table->string('reference', 120)->nullable();
                $table->text('note')->nullable();
                $table->string('statut', 24)->default('requested');
                $table->string('fedapay_payout_id', 80)->nullable();
                $table->string('fedapay_transaction_id', 80)->nullable()->unique();
                $table->string('fedapay_statut', 40)->nullable();
                $table->string('telephone_destinataire', 30)->nullable();
                $table->string('mode_fedapay', 30)->nullable();
                $table->string('periode_revenu', 7)->nullable()->index();
                $table->timestamp('date_demande')->nullable();
                $table->timestamp('date_traitement')->nullable();
                $table->timestamp('date_versement')->nullable();
                $table->text('erreur_fedapay')->nullable();
                $table->index(['id_destinataire', 'role_destinataire', 'date_demande']);
                $table->timestamps();
            });
        } else {
            Schema::table('versements', function (Blueprint $table) {
                $columns = [
                    'id_destinataire' => fn () => $table->unsignedBigInteger('id_destinataire')->nullable(),
                    'role_destinataire' => fn () => $table->string('role_destinataire', 30)->default('Auteur'),
                    'id_admin' => fn () => $table->unsignedBigInteger('id_admin')->nullable(),
                    'montant' => fn () => $table->decimal('montant', 12, 2)->default(0),
                    'devise' => fn () => $table->string('devise', 8)->default('XOF'),
                    'methode' => fn () => $table->string('methode', 100)->nullable(),
                    'reference' => fn () => $table->string('reference', 120)->nullable(),
                    'note' => fn () => $table->text('note')->nullable(),
                    'statut' => fn () => $table->string('statut', 24)->default('requested'),
                    'fedapay_payout_id' => fn () => $table->string('fedapay_payout_id', 80)->nullable(),
                    'fedapay_transaction_id' => fn () => $table->string('fedapay_transaction_id', 80)->nullable(),
                    'fedapay_statut' => fn () => $table->string('fedapay_statut', 40)->nullable(),
                    'telephone_destinataire' => fn () => $table->string('telephone_destinataire', 30)->nullable(),
                    'mode_fedapay' => fn () => $table->string('mode_fedapay', 30)->nullable(),
                    'periode_revenu' => fn () => $table->string('periode_revenu', 7)->nullable(),
                    'date_demande' => fn () => $table->timestamp('date_demande')->nullable(),
                    'date_traitement' => fn () => $table->timestamp('date_traitement')->nullable(),
                    'date_versement' => fn () => $table->timestamp('date_versement')->nullable(),
                    'erreur_fedapay' => fn () => $table->text('erreur_fedapay')->nullable(),
                ];

                foreach ($columns as $column => $addColumn) {
                    if (!Schema::hasColumn('versements', $column)) {
                        $addColumn();
                    }
                }
                foreach (['created_at', 'updated_at'] as $column) {
                    if (!Schema::hasColumn('versements', $column)) {
                        $table->timestamp($column)->nullable();
                    }
                }
            });

            if (Schema::hasColumn('versements', 'date_versement')) {
                Schema::table('versements', fn (Blueprint $table) => $table->timestamp('date_versement')->nullable()->change());
            }

            $payoutIndexes = collect(DB::select("SELECT indexname FROM pg_indexes WHERE tablename = 'versements'"))
                ->pluck('indexname')->all();
            if (!in_array('versements_fedapay_transaction_id_unique', $payoutIndexes, true)) {
                Schema::table('versements', fn (Blueprint $table) => $table->unique('fedapay_transaction_id'));
            }
            if (!in_array('versements_periode_revenu_index', $payoutIndexes, true)) {
                Schema::table('versements', fn (Blueprint $table) => $table->index('periode_revenu'));
            }
            if (!in_array('versements_id_destinataire_role_destinataire_date_demande_index', $payoutIndexes, true)) {
                Schema::table('versements', fn (Blueprint $table) => $table->index(['id_destinataire', 'role_destinataire', 'date_demande']));
            }
        }

        if (Schema::hasTable('utilisateurs')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                if (!Schema::hasColumn('utilisateurs', 'telephone_mobile_money')) {
                    $table->string('telephone_mobile_money', 30)->nullable();
                }
                if (!Schema::hasColumn('utilisateurs', 'mode_mobile_money')) {
                    $table->string('mode_mobile_money', 30)->nullable();
                }
            });
        }
    }

    public function down(): void
    {
        // This is a forward-only reconciliation migration: dropping these
        // columns could destroy finance records already created by the app.
    }
};
