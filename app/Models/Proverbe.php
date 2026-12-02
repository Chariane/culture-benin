<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Proverbe extends Model
{
    protected $table = 'proverbes';
    protected $primaryKey = 'id_proverbe';

    protected $fillable = [
        'id_langue',
        'id_region',
        'texte',
        'traduction',
        'explication',
        'publie',
        'ordre',
    ];

    protected $casts = [
        'publie' => 'boolean',
        'ordre' => 'integer',
    ];

    public function langue()
    {
        return $this->belongsTo(Langue::class, 'id_langue', 'id_langue');
    }

    public function region()
    {
        return $this->belongsTo(Region::class, 'id_region', 'id_region');
    }
}
