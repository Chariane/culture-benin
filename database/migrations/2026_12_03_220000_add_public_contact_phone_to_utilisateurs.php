<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('utilisateurs', 'telephone_contact')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                $table->string('telephone_contact', 40)->nullable();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('utilisateurs', 'telephone_contact')) {
            Schema::table('utilisateurs', function (Blueprint $table) {
                $table->dropColumn('telephone_contact');
            });
        }
    }
};
