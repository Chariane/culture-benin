<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Langue;

class LangueSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Langue::firstOrCreate(['code_langue'=>'FR'], ['nom_langue'=>'Français']);
        Langue::firstOrCreate(['code_langue'=>'EN'], ['nom_langue'=>'English']);
        Langue::firstOrCreate(['code_langue'=>'GN'], ['nom_langue'=>'Goun']);
        Langue::firstOrCreate(['code_langue'=>'FN'], ['nom_langue'=>'Fon']);
        Langue::firstOrCreate(['code_langue'=>'YB'], ['nom_langue'=>'Yoruba']);
        Langue::firstOrCreate(['code_langue'=>'DN'], ['nom_langue'=>'Dendi']);
        Langue::firstOrCreate(['code_langue'=>'MN'], ['nom_langue'=>'Mina']);
        Langue::firstOrCreate(['code_langue'=>'TR'], ['nom_langue'=>'Tori']);
        Langue::firstOrCreate(['code_langue'=>'NT'], ['nom_langue'=>'Natimba']);
        Langue::firstOrCreate(['code_langue'=>'BA'], ['nom_langue'=>'Baatonum']);
        Langue::firstOrCreate(['code_langue'=>'AJA'], ['nom_langue'=>'Aja']);
        Langue::firstOrCreate(['code_langue'=>'EE'], ['nom_langue'=>'Ewe']);
        Langue::firstOrCreate(['code_langue'=>'TBZ'], ['nom_langue'=>'Ditammari']);
        Langue::firstOrCreate(['code_langue'=>'FF'], ['nom_langue'=>'Fulfulde']);
        Langue::firstOrCreate(['code_langue'=>'HA'], ['nom_langue'=>'Hausa']);
        Langue::firstOrCreate(['code_langue'=>'MHI'], ['nom_langue'=>'Mahi']);
        Langue::firstOrCreate(['code_langue'=>'WAM'], ['nom_langue'=>'Waama']);
        Langue::firstOrCreate(['code_langue'=>'YOM'], ['nom_langue'=>'Yom']);
    }
}
