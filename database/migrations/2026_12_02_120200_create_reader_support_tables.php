<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('views')) {
            Schema::table('views', function (Blueprint $table) {
                if (! Schema::hasColumn('views', 'progression')) {
                    $table->unsignedTinyInteger('progression')->default(0);
                }
                if (! Schema::hasColumn('views', 'termine')) {
                    $table->boolean('termine')->default(false);
                }
                if (! Schema::hasColumn('views', 'derniere_lecture')) {
                    $table->timestamp('derniere_lecture')->nullable();
                }
            });
        }

        if (! Schema::hasTable('objectifs_lecture')) {
            Schema::create('objectifs_lecture', function (Blueprint $table) {
                $table->id('id_objectif');
                $table->foreignId('id_utilisateur')->unique()->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
                $table->unsignedSmallInteger('objectif_mensuel')->default(10);
                $table->unsignedSmallInteger('objectif_hebdomadaire')->default(3);
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('notifications')) {
            Schema::create('notifications', function (Blueprint $table) {
                $table->id('id_notification');
                $table->foreignId('id_utilisateur')->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
                $table->string('type_notification', 50);
                $table->string('titre');
                $table->text('message');
                $table->string('lien')->nullable();
                $table->boolean('est_lue')->default(false);
                $table->timestamp('date_creation')->useCurrent();
                $table->timestamp('date_lecture')->nullable();
                $table->timestamps();
                $table->index(['id_utilisateur', 'est_lue', 'date_creation']);
            });
        }

        if (! Schema::hasTable('notification_preferences')) {
            Schema::create('notification_preferences', function (Blueprint $table) {
                $table->id('id_preference');
                $table->foreignId('id_utilisateur')->unique()->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
                $table->boolean('nouveaux_contenus')->default(true);
                $table->boolean('commentaires')->default(true);
                $table->boolean('likes')->default(true);
                $table->boolean('messages')->default(true);
                $table->boolean('marketing')->default(false);
                $table->boolean('notifications_email')->default(true);
                $table->boolean('notifications_push')->default(true);
                $table->timestamp('date_modification')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('collections')) {
            Schema::create('collections', function (Blueprint $table) {
                $table->id('id_collection');
                $table->foreignId('id_utilisateur')->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
                $table->string('nom_collection');
                $table->text('description')->nullable();
                $table->boolean('is_privee')->default(true);
                $table->timestamp('date_creation')->useCurrent();
                $table->timestamp('date_modification')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('collection_contenu')) {
            Schema::create('collection_contenu', function (Blueprint $table) {
                $table->foreignId('id_collection')->constrained('collections', 'id_collection')->cascadeOnDelete();
                $table->foreignId('id_contenu')->constrained('contenus', 'id_contenu')->cascadeOnDelete();
                $table->unsignedInteger('ordre')->default(0);
                $table->text('note')->nullable();
                $table->timestamp('date_ajout')->useCurrent();
                $table->primary(['id_collection', 'id_contenu']);
            });
        }

        if (! Schema::hasTable('historique_recherche')) {
            Schema::create('historique_recherche', function (Blueprint $table) {
                $table->id('id_recherche');
                $table->foreignId('id_utilisateur')->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
                $table->string('terme_recherche')->nullable();
                $table->json('filtres')->nullable();
                $table->unsignedInteger('nombre_resultats')->default(0);
                $table->timestamp('date_recherche')->useCurrent();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('portefeuilles')) {
            Schema::create('portefeuilles', function (Blueprint $table) {
                $table->id('id_portefeuille');
                $table->foreignId('id_utilisateur')->unique()->constrained('utilisateurs', 'id_utilisateur')->cascadeOnDelete();
                $table->decimal('solde', 12, 2)->default(0);
                $table->string('devise', 3)->default('XOF');
                $table->timestamp('date_creation')->useCurrent();
                $table->timestamp('date_modification')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('transactions_portefeuille')) {
            Schema::create('transactions_portefeuille', function (Blueprint $table) {
                $table->id('id_transaction');
                $table->foreignId('id_portefeuille')->constrained('portefeuilles', 'id_portefeuille')->cascadeOnDelete();
                $table->string('type_transaction', 30);
                $table->decimal('montant', 12, 2);
                $table->text('description')->nullable();
                $table->string('reference')->nullable()->unique();
                $table->string('statut', 30)->default('en_attente');
                $table->timestamp('date_transaction')->useCurrent();
                $table->timestamp('date_completion')->nullable();
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('transactions_portefeuille');
        Schema::dropIfExists('portefeuilles');
        Schema::dropIfExists('historique_recherche');
        Schema::dropIfExists('collection_contenu');
        Schema::dropIfExists('collections');
        Schema::dropIfExists('notification_preferences');
        Schema::dropIfExists('notifications');
        Schema::dropIfExists('objectifs_lecture');

        if (Schema::hasTable('views')) {
            Schema::table('views', function (Blueprint $table) {
                $columns = array_filter(['progression', 'termine', 'derniere_lecture'], fn ($column) => Schema::hasColumn('views', $column));
                if ($columns) {
                    $table->dropColumn($columns);
                }
            });
        }
    }
};
