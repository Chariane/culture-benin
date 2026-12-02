<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('contenus', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });

        Schema::table('regions', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });

        Schema::table('utilisateurs', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
        });

        foreach (DB::table('contenus')->orderBy('id_contenu')->get() as $contenu) {
            DB::table('contenus')->where('id_contenu', $contenu->id_contenu)->update([
                'slug' => $this->uniqueSlug('contenus', Str::slug($contenu->titre), $contenu->id_contenu),
            ]);
        }

        foreach (DB::table('regions')->orderBy('id_region')->get() as $region) {
            DB::table('regions')->where('id_region', $region->id_region)->update([
                'slug' => $this->uniqueSlug('regions', Str::slug($region->nom_region), $region->id_region),
            ]);
        }

        foreach (DB::table('utilisateurs')->orderBy('id_utilisateur')->get() as $utilisateur) {
            $name = trim(($utilisateur->prenom ?? '') . ' ' . ($utilisateur->nom ?? ''));
            DB::table('utilisateurs')->where('id_utilisateur', $utilisateur->id_utilisateur)->update([
                'slug' => $this->uniqueSlug('utilisateurs', Str::slug($name ?: 'auteur'), $utilisateur->id_utilisateur),
            ]);
        }
    }

    public function down(): void
    {
        Schema::table('utilisateurs', fn (Blueprint $table) => $table->dropUnique(['slug'])->dropColumn('slug'));
        Schema::table('regions', fn (Blueprint $table) => $table->dropUnique(['slug'])->dropColumn('slug'));
        Schema::table('contenus', fn (Blueprint $table) => $table->dropUnique(['slug'])->dropColumn('slug'));
    }

    private function uniqueSlug(string $table, string $base, int $id): string
    {
        $base = $base ?: 'contenu';
        $slug = $base;
        $suffix = 2;

        while (DB::table($table)->where('slug', $slug)->whereNotIn(
            match ($table) {
                'contenus' => 'id_contenu',
                'regions' => 'id_region',
                default => 'id_utilisateur',
            },
            [$id]
        )->exists()) {
            $slug = $base . '-' . $suffix++;
        }

        return $slug;
    }
};
