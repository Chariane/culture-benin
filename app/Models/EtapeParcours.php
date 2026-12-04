<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtapeParcours extends Model
{
    protected $table = 'etapes_parcours';
    protected $primaryKey = 'id_etape';

    protected $fillable = [
        'id_parcours', 'ordre', 'categorie', 'titre', 'lieu', 'heure_debut',
        'duree_minutes', 'adresse', 'description', 'latitude', 'longitude', 'url_carte', 'id_contenu',
    ];

    protected $casts = ['latitude' => 'decimal:7', 'longitude' => 'decimal:7'];

    public function parcours()
    {
        return $this->belongsTo(ParcoursCulturel::class, 'id_parcours', 'id_parcours');
    }

    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_contenu', 'id_contenu');
    }
}
