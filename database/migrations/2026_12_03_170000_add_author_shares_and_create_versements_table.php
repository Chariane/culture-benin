<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('paiements', function (Blueprint $table) {
            $table->unsignedBigInteger('id_auteur')->nullable()->after('id_lecteur');
            $table->decimal('part_auteur', 12, 2)->nullable()->after('montant');
            $table->decimal('part_plateforme', 12, 2)->nullable()->after('part_auteur');
            $table->foreign('id_auteur')->references('id_utilisateur')->on('utilisateurs')->nullOnDelete();
            $table->index(['id_auteur', 'statut']);
        });

        $pourcentage = max(0, min(100, (float) env('AUTHOR_REVENUE_SHARE_PERCENTAGE', 40)));
        DB::table('paiements as p')
            ->join('contenus as c', 'c.id_contenu', '=', 'p.id_contenu')
            ->where('c.premium', true)
            ->select(['p.id_paiement', 'p.montant', 'c.id_auteur'])
            ->orderBy('p.id_paiement')
            ->chunk(250, function ($paiements) use ($pourcentage) {
                foreach ($paiements as $paiement) {
                    $partAuteur = round((float) $paiement->montant * $pourcentage / 100, 2);
                    DB::table('paiements')->where('id_paiement', $paiement->id_paiement)->update([
                        'id_auteur' => $paiement->id_auteur,
                        'part_auteur' => $partAuteur,
                        'part_plateforme' => round((float) $paiement->montant - $partAuteur, 2),
                    ]);
                }
            });

        Schema::create('versements', function (Blueprint $table) {
            $table->id('id_versement');
            $table->unsignedBigInteger('id_destinataire');
            $table->string('role_destinataire', 30);
            $table->unsignedBigInteger('id_admin')->nullable();
            $table->decimal('montant', 12, 2);
            $table->string('devise', 8)->default('XOF');
            $table->string('methode', 80)->nullable();
            $table->string('reference', 120)->nullable();
            $table->text('note')->nullable();
            $table->timestamp('date_versement');
            $table->timestamps();

            $table->foreign('id_destinataire')->references('id_utilisateur')->on('utilisateurs')->cascadeOnDelete();
            $table->foreign('id_admin')->references('id_utilisateur')->on('utilisateurs')->nullOnDelete();
            $table->index(['id_destinataire', 'role_destinataire', 'date_versement']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('versements');
        Schema::table('paiements', function (Blueprint $table) {
            $table->dropForeign(['id_auteur']);
            $table->dropIndex(['id_auteur', 'statut']);
            $table->dropColumn(['id_auteur', 'part_auteur', 'part_plateforme']);
        });
    }
};
