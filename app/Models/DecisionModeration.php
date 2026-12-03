<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DecisionModeration extends Model
{
    protected $table = 'decisions_moderation';

    protected $fillable = ['id_contenu', 'id_moderateur', 'statut_precedent', 'statut_decision', 'note', 'date_decision'];

    protected $casts = ['date_decision' => 'datetime'];

    public function moderateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_moderateur', 'id_utilisateur');
    }

    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_contenu', 'id_contenu');
    }
}
