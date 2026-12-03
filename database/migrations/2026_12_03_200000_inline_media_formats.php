<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('medias', function (Blueprint $table) {
            $table->string('format', 24)->nullable()->after('chemin');
        });

        $legacyTypesExist = Schema::hasTable('type_medias') && Schema::hasColumn('medias', 'id_type_media');
        $mediaRows = DB::table('medias');
        if ($legacyTypesExist) {
            $mediaRows->leftJoin('type_medias', 'medias.id_type_media', '=', 'type_medias.id_type_media')
                ->select('medias.id_media', 'medias.chemin', 'type_medias.nom_media');
        } else {
            $mediaRows->select('medias.id_media', 'medias.chemin');
        }
        $mediaRows->orderBy('medias.id_media')->chunk(250, function ($rows): void {
                foreach ($rows as $row) {
                    $path = parse_url((string) $row->chemin, PHP_URL_PATH) ?: (string) $row->chemin;
                    $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
                    $legacyFormat = match (mb_strtolower((string) ($row->nom_media ?? ''))) {
                        'image', 'photo', 'photographie' => 'image',
                        'vidéo', 'video' => 'video',
                        'audio', 'son' => 'audio',
                        'pdf', 'document' => 'pdf',
                        default => 'file',
                    };

                    DB::table('medias')->where('id_media', $row->id_media)->update([
                        'format' => $extension !== '' ? $extension : $legacyFormat,
                    ]);
                }
            });

        if (Schema::hasColumn('medias', 'id_type_media')) {
            Schema::table('medias', function (Blueprint $table) {
                $table->dropForeign(['id_type_media']);
                $table->dropColumn('id_type_media');
            });
        }

        Schema::dropIfExists('type_medias');
    }

    public function down(): void
    {
        Schema::create('type_medias', function (Blueprint $table) {
            $table->id('id_type_media');
            $table->string('nom_media')->unique();
            $table->timestamps();
        });

        DB::table('type_medias')->insert([
            ['nom_media' => 'Image', 'created_at' => now(), 'updated_at' => now()],
            ['nom_media' => 'Vidéo', 'created_at' => now(), 'updated_at' => now()],
            ['nom_media' => 'Audio', 'created_at' => now(), 'updated_at' => now()],
            ['nom_media' => 'Document', 'created_at' => now(), 'updated_at' => now()],
        ]);

        Schema::table('medias', function (Blueprint $table) {
            $table->unsignedBigInteger('id_type_media')->nullable()->after('format');
            $table->foreign('id_type_media')->references('id_type_media')->on('type_medias')->nullOnDelete();
        });

        $ids = DB::table('type_medias')->pluck('id_type_media', 'nom_media');
        DB::table('medias')->select('id_media', 'format')->orderBy('id_media')->chunk(250, function ($rows) use ($ids): void {
            foreach ($rows as $row) {
                $format = strtolower((string) $row->format);
                $type = match (true) {
                    in_array($format, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'avif', 'svg', 'image'], true) => 'Image',
                    in_array($format, ['mp4', 'mov', 'avi', 'mkv', 'webm', 'video'], true) => 'Vidéo',
                    in_array($format, ['mp3', 'wav', 'ogg', 'm4a', 'aac', 'audio'], true) => 'Audio',
                    default => 'Document',
                };
                DB::table('medias')->where('id_media', $row->id_media)->update(['id_type_media' => $ids[$type] ?? null]);
            }
        });

        Schema::table('medias', function (Blueprint $table) {
            $table->dropColumn('format');
        });
    }
};
