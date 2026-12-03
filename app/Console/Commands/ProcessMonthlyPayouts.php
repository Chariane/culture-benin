<?php

namespace App\Console\Commands;

use App\Models\Paiement;
use App\Models\Utilisateur;
use App\Models\Versement;
use App\Services\FedaPayPayoutService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Throwable;

class ProcessMonthlyPayouts extends Command
{
    protected $signature = 'payouts:process-monthly';

    protected $description = 'Inscrire et envoyer à FedaPay les versements autorisés d’au moins 1 000 XOF en fin de mois';

    public function handle(): int
    {
        if (!now('Africa/Porto-Novo')->isLastOfMonth()) {
            $this->info('Aucune action : le traitement des versements est réservé au dernier jour du mois.');
            return self::SUCCESS;
        }

        if (!Schema::hasTable('versements') || !Schema::hasColumn('versements', 'statut')
            || !Schema::hasColumn('paiements', 'id_auteur') || !Schema::hasColumn('paiements', 'part_auteur')
            || !Schema::hasColumn('utilisateurs', 'telephone_mobile_money') || !Schema::hasColumn('utilisateurs', 'mode_mobile_money')) {
            $this->error('Les migrations du registre des versements et des coordonnées Mobile Money doivent être appliquées.');
            return self::FAILURE;
        }

        try {
            $fedapay = app(FedaPayPayoutService::class);
        } catch (Throwable $exception) {
            Log::error('Monthly payout run could not initialize FedaPay', ['error' => $exception->getMessage()]);
            $this->error($exception->getMessage());
            return self::FAILURE;
        }

        $this->queueEligibleAuthors();

        $monthStart = now('Africa/Porto-Novo')->startOfMonth();
        $ready = Versement::query()
            ->where(function ($query) use ($monthStart) {
                $query->where('statut', 'requested')
                    ->orWhere(fn ($failed) => $failed->where('statut', 'failed')->whereNull('fedapay_payout_id')
                        ->where(fn ($attempt) => $attempt->whereNull('date_traitement')->orWhere('date_traitement', '<', $monthStart)));
            })
            ->where('montant', '>=', 1000)
            ->where(function ($query) {
                $query->where('role_destinataire', 'Auteur')
                    ->orWhere(fn ($moderators) => $moderators->where('role_destinataire', 'Modérateur')->whereNotNull('id_admin'));
            })
            ->orderBy('date_demande')
            ->get();

        $sentToProvider = 0;
        $failed = 0;
        foreach ($ready as $versement) {
            try {
                $result = $fedapay->send($versement, $versement->destinataire);
                $sentToProvider++;
                $this->line("Versement #{$versement->id_versement} transmis à FedaPay ({$result['status']}).");
            } catch (Throwable $exception) {
                $versement->forceFill([
                    'statut' => $versement->fedapay_payout_id ? 'requested' : 'failed',
                    'erreur_fedapay' => mb_substr($exception->getMessage(), 0, 1000),
                    'date_traitement' => now('Africa/Porto-Novo'),
                ])->save();
                Log::warning('Monthly FedaPay payout failed', [
                    'versement_id' => $versement->id_versement,
                    'recipient_id' => $versement->id_destinataire,
                    'error' => $exception->getMessage(),
                ]);
                $failed++;
                $this->error("Versement #{$versement->id_versement} : {$exception->getMessage()}");
            }
        }

        $this->info("Traitement mensuel terminé : {$sentToProvider} demande(s) transmise(s), {$failed} échec(s).");
        return $failed > 0 ? self::FAILURE : self::SUCCESS;
    }

    private function queueEligibleAuthors(): void
    {
        $month = now('Africa/Porto-Novo')->format('Y-m');
        $percentage = max(0, min(100, (float) config('finance.author_share_percentage', 40)));

        Utilisateur::whereHas('role', fn ($query) => $query->where('nom', 'Auteur'))
            ->select(['id_utilisateur', 'telephone_mobile_money', 'mode_mobile_money'])
            ->orderBy('id_utilisateur')
            ->chunkById(100, function ($authors) use ($month, $percentage) {
                foreach ($authors as $author) {
                    if (!$author->telephone_mobile_money || !$author->mode_mobile_money) {
                        continue;
                    }

                    DB::transaction(function () use ($author, $month, $percentage) {
                        $lockedAuthor = Utilisateur::whereKey($author->id_utilisateur)->lockForUpdate()->first();
                        if (!$lockedAuthor || Versement::where('id_destinataire', $lockedAuthor->id_utilisateur)
                            ->where('role_destinataire', 'Auteur')->where('note', 'Versement automatique mensuel ' . $month)->exists()) {
                            return;
                        }
                        if (Versement::where('id_destinataire', $lockedAuthor->id_utilisateur)->where('role_destinataire', 'Auteur')
                            ->where('statut', 'failed')->whereNull('fedapay_payout_id')->exists()) {
                            return; // Retry the previous failed monthly instruction before creating another one.
                        }

                        $earned = (float) Paiement::where('statut', 'success')
                            ->where('id_auteur', $lockedAuthor->id_utilisateur)->sum('part_auteur');
                        $committed = (float) Versement::where('id_destinataire', $lockedAuthor->id_utilisateur)
                            ->where('role_destinataire', 'Auteur')->whereIn('statut', ['requested', 'processing', 'sent'])->sum('montant');
                        $available = max(0, floor($earned - $committed));
                        if ($available < 1000) {
                            return;
                        }

                        Versement::create([
                            'id_destinataire' => $lockedAuthor->id_utilisateur,
                            'role_destinataire' => 'Auteur',
                            'montant' => min(500000, $available),
                            'devise' => 'XOF',
                            'telephone_destinataire' => $lockedAuthor->telephone_mobile_money,
                            'mode_fedapay' => $lockedAuthor->mode_mobile_money,
                            'methode' => 'FedaPay · ' . $lockedAuthor->mode_mobile_money,
                            'statut' => 'requested',
                            'date_demande' => now('Africa/Porto-Novo'),
                            'note' => 'Versement automatique mensuel ' . $month,
                        ]);
                    });
                }
            }, 'id_utilisateur');
    }
}
