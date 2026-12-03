<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Partage extends Model
{
    protected $table = 'partages';

    protected $fillable = ['id_contenu', 'id_utilisateur'];

    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_contenu', 'id_contenu');
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }
}
