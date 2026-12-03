<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DemandeAuteur extends Model
{
    protected $table = 'demandes_auteur';
    protected $primaryKey = 'id_demande_auteur';

    protected $fillable = [
        'id_utilisateur',
        'email_contact',
        'telephone',
        'profession',
        'ville',
        'domaines',
        'presentation',
        'motivation',
        'experience',
        'liens_portfolio',
        'consentement',
        'statut',
        'motif_decision',
        'id_decideur',
        'date_decision',
    ];

    protected function casts(): array
    {
        return [
            'domaines' => 'array',
            'liens_portfolio' => 'array',
            'consentement' => 'boolean',
            'date_decision' => 'datetime',
        ];
    }

    public function utilisateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_utilisateur', 'id_utilisateur');
    }

    public function decideur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_decideur', 'id_utilisateur');
    }

    public function scopeEnAttente($query)
    {
        return $query->where('statut', 'pending');
    }
}
