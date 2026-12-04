<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Langue extends Model
{
    protected $table = 'langues';
    protected $primaryKey = 'id_langue';
    public $incrementing = true;
    protected $keyType = 'int';

    protected $fillable = ['nom_langue', 'code_langue', 'description'];

    public function auteursContributeurs()
    {
        return $this->belongsToMany(Utilisateur::class, 'auteur_langues', 'id_langue', 'id_utilisateur')
            ->withTimestamps();
    }
}

