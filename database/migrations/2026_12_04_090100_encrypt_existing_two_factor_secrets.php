<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('utilisateurs') || ! Schema::hasColumn('utilisateurs', 'google2fa_secret')) {
            return;
        }

        DB::table('utilisateurs')->whereNotNull('google2fa_secret')
            ->where('google2fa_secret', '!=', '')
            ->orderBy('id_utilisateur')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    DB::table('utilisateurs')->where('id_utilisateur', $user->id_utilisateur)
                        ->update(['google2fa_secret' => Crypt::encryptString($user->google2fa_secret)]);
                }
            }, 'id_utilisateur');
    }

    public function down(): void
    {
        if (! Schema::hasTable('utilisateurs') || ! Schema::hasColumn('utilisateurs', 'google2fa_secret')) {
            return;
        }

        DB::table('utilisateurs')->whereNotNull('google2fa_secret')
            ->where('google2fa_secret', '!=', '')
            ->orderBy('id_utilisateur')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    try {
                        $secret = Crypt::decryptString($user->google2fa_secret);
                    } catch (\Throwable) {
                        $secret = $user->google2fa_secret;
                    }
                    DB::table('utilisateurs')->where('id_utilisateur', $user->id_utilisateur)
                        ->update(['google2fa_secret' => $secret]);
                }
            }, 'id_utilisateur');
    }
};
