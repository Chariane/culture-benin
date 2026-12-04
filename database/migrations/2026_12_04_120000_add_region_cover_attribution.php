<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $columns = [
            'image_description' => fn (Blueprint $table) => $table->string('image_description', 255)->nullable(),
            'image_credit' => fn (Blueprint $table) => $table->string('image_credit', 180)->nullable(),
            'image_source_url' => fn (Blueprint $table) => $table->string('image_source_url', 500)->nullable(),
        ];

        foreach ($columns as $name => $addColumn) {
            if (! Schema::hasColumn('regions', $name)) {
                Schema::table('regions', $addColumn);
            }
        }
    }

    public function down(): void
    {
        $columns = array_values(array_filter(
            ['image_description', 'image_credit', 'image_source_url'],
            fn ($column) => Schema::hasColumn('regions', $column),
        ));

        if ($columns) {
            Schema::table('regions', fn (Blueprint $table) => $table->dropColumn($columns));
        }
    }
};
