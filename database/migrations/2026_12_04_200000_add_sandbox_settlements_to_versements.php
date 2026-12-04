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
            if (!Schema::hasColumn('versements', 'fedapay_transaction_id')) {
                $table->string('fedapay_transaction_id', 80)->nullable()->unique();
            }
            if (!Schema::hasColumn('versements', 'periode_revenu')) {
                $table->string('periode_revenu', 7)->nullable()->index();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('versements')) {
            return;
        }

        Schema::table('versements', function (Blueprint $table) {
            if (Schema::hasColumn('versements', 'fedapay_transaction_id')) {
                $table->dropUnique(['fedapay_transaction_id']);
                $table->dropColumn('fedapay_transaction_id');
            }
            if (Schema::hasColumn('versements', 'periode_revenu')) {
                $table->dropIndex(['periode_revenu']);
                $table->dropColumn('periode_revenu');
            }
        });
    }
};
