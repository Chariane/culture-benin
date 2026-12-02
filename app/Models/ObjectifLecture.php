<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ObjectifLecture extends Model
{
    protected $table = 'objectifs_lecture';
    protected $primaryKey = 'id_objectif';

    protected $fillable = [
        'id_utilisateur',
        'objectif_mensuel',
        'objectif_hebdomadaire',
    ];

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
