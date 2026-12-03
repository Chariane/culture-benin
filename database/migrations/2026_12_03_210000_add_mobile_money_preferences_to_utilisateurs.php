<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('utilisateurs')) {
            return;
        }

        Schema::table('utilisateurs', function (Blueprint $table) {
            if (!Schema::hasColumn('utilisateurs', 'telephone_mobile_money')) {
                $table->string('telephone_mobile_money', 20)->nullable();
            }
            if (!Schema::hasColumn('utilisateurs', 'mode_mobile_money')) {
                $table->string('mode_mobile_money', 30)->nullable();
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('utilisateurs')) {
            return;
        }

        Schema::table('utilisateurs', function (Blueprint $table) {
            $columns = array_values(array_filter(['telephone_mobile_money', 'mode_mobile_money'], fn ($column) => Schema::hasColumn('utilisateurs', $column)));
            if ($columns) {
                $table->dropColumn($columns);
            }
        });
    }
};
