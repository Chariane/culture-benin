<?php

namespace Database\Seeders;

use App\Models\Langue;
use App\Models\Proverbe;
use Illuminate\Database\Seeder;

class ProverbeSeeder extends Seeder
{
    public function run(): void
    {
        $proverbes = [
            [
                'code_langue' => 'FN',
                'texte' => 'Alɔ ɖokpó nɔ́n gán xwé á.',
                'traduction' => 'Une seule main ne peut pas couvrir le toit de la maison.',
                'explication' => 'La force d’une communauté naît de l’entraide.',
            ],
            [
                'code_langue' => 'YB',
                'texte' => 'Ọ̀rọ̀ kì í tán lẹ́nu àgbà.',
                'traduction' => 'La parole sage ne s’épuise jamais dans la bouche des anciens.',
                'explication' => 'La mémoire orale reste une bibliothèque vivante.',
            ],
            [
                'code_langue' => 'BA',
                'texte' => 'Gàbà gèé n’yɛ̀ tɔ́nɔ́.',
                'traduction' => 'Celui qui écoute la rivière connaît la saison des pluies.',
                'explication' => 'Observer la nature guide les gestes du quotidien.',
            ],
        ];

        foreach ($proverbes as $index => $proverbe) {
            $langue = Langue::where('code_langue', $proverbe['code_langue'])->first();

            if (! $langue) {
                continue;
            }

            Proverbe::firstOrCreate(
                ['id_langue' => $langue->id_langue, 'texte' => $proverbe['texte']],
                [
                    'traduction' => $proverbe['traduction'],
                    'explication' => $proverbe['explication'],
                    'publie' => true,
                    'ordre' => $index + 1,
                ]
            );
        }
    }
}
