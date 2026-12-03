<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;

class Paiement extends Model
{
    protected $table = 'paiements';
    protected $primaryKey = 'id_paiement';
    
    protected $fillable = [
        'id_contenu',
        'id_lecteur',
        'id_transaction',
        'date_paiement',
        'montant',
        'methode_paiement',
        'statut',
        'metadata',
        'id_auteur',
        'part_auteur',
        'part_plateforme',
    ];

    protected $casts = [
        'date_paiement' => 'datetime',
        'montant' => 'decimal:2',
        'metadata' => 'array',
    ];

    protected static function booted(): void
    {
        static::saving(function (Paiement $paiement) {
            if (!Schema::hasColumn('paiements', 'id_auteur') || !Schema::hasColumn('paiements', 'part_auteur')) {
                return;
            }

            if (!$paiement->isDirty('statut') || $paiement->statut !== 'success' || $paiement->id_auteur) {
                return;
            }

            $contenu = $paiement->relationLoaded('contenu')
                ? $paiement->contenu
                : Contenu::find($paiement->id_contenu);

            if (!$contenu || !$contenu->premium || !$contenu->id_auteur) {
                return;
            }

            $pourcentage = max(0, min(100, (float) config('finance.author_share_percentage', 40)));
            $partAuteur = round((float) $paiement->montant * $pourcentage / 100, 2);

            $paiement->id_auteur = $contenu->id_auteur;
            $paiement->part_auteur = $partAuteur;
            $paiement->part_plateforme = round((float) $paiement->montant - $partAuteur, 2);
        });
    }

    // Relations
    public function contenu()
    {
        return $this->belongsTo(Contenu::class, 'id_contenu');
    }

    public function lecteur()
    {
        return $this->belongsTo(Utilisateur::class, 'id_lecteur');
    }

    public function transactionPortefeuille()
    {
        return $this->hasOne(TransactionPortefeuille::class, 'reference', 'id_transaction');
    }

     public $timestamps = false;
}
