<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'chef_lieu' => fn (Blueprint $table) => $table->string('chef_lieu', 160)->nullable(),
            'presentation_culturelle' => fn (Blueprint $table) => $table->text('presentation_culturelle')->nullable(),
            'repere_geographique' => fn (Blueprint $table) => $table->text('repere_geographique')->nullable(),
            'latitude' => fn (Blueprint $table) => $table->decimal('latitude', 10, 7)->nullable(),
            'longitude' => fn (Blueprint $table) => $table->decimal('longitude', 10, 7)->nullable(),
            'image_couverture' => fn (Blueprint $table) => $table->string('image_couverture')->nullable(),
            'annee_population' => fn (Blueprint $table) => $table->unsignedSmallInteger('annee_population')->nullable(),
            'source_donnees' => fn (Blueprint $table) => $table->string('source_donnees', 500)->nullable(),
        ];

        foreach ($columns as $name => $addColumn) {
            if (!Schema::hasColumn('regions', $name)) {
                Schema::table('regions', $addColumn);
            }
        }
    }

    public function down(): void
    {
        $columns = ['chef_lieu', 'presentation_culturelle', 'repere_geographique', 'latitude', 'longitude', 'image_couverture', 'annee_population', 'source_donnees'];
        $existing = array_values(array_filter($columns, fn ($column) => Schema::hasColumn('regions', $column)));

        if ($existing) {
            Schema::table('regions', fn (Blueprint $table) => $table->dropColumn($existing));
        }
    }
};
