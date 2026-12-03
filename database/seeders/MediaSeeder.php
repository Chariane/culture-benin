<?php

namespace Database\Seeders;

use App\Models\Contenu;
use App\Models\Langue;
use App\Models\Media;
use Illuminate\Database\Seeder;

class MediaSeeder extends Seeder
{
    public function run(): void
    {
        $langue = Langue::first();
        foreach (Contenu::all() as $contenu) {
            Media::firstOrCreate([
                'id_contenu' => $contenu->id_contenu,
                'chemin' => 'images/culture-beninoise.jpg',
            ], [
                'format' => 'jpg',
                'id_langue' => $langue?->id_langue ?? $contenu->id_langue,
            ]);
        }
    }
}
