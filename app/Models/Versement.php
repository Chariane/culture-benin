<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Versement extends Model
{
    protected $table = 'versements';

    protected $primaryKey = 'id_versement';

    protected $fillable = [
        'id_destinataire', 'role_destinataire', 'id_admin', 'montant',
        'devise', 'methode', 'reference', 'note', 'date_versement',
        'statut', 'fedapay_payout_id', 'fedapay_statut', 'telephone_destinataire',
        'mode_fedapay', 'date_demande', 'date_traitement', 'erreur_fedapay',
        'fedapay_transaction_id', 'periode_revenu',
    ];

    protected $casts = [
        'montant' => 'decimal:2',
        'date_versement' => 'datetime',
        'date_demande' => 'datetime',
        'date_traitement' => 'datetime',
    ];

    public function destinataire()
    {
        return $this->belongsTo(Utilisateur::class, 'id_destinataire', 'id_utilisateur');
    }

    public function administrateur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_admin', 'id_utilisateur');
    }

    public function scopeConfirme($query)
    {
        return $query->where('statut', 'sent');
    }
}
