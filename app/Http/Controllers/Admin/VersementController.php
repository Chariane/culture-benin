<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contenu;
use App\Models\Paiement;
use App\Models\Utilisateur;
use App\Models\Versement;
use App\Services\FedaPayPayoutService;
use App\Models\DecisionModeration;
use App\Services\FedaPaySandboxSettlementService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\ValidationException;

class VersementController extends Controller
{
    public function index()
    {
        $hasAuthorLedger = Schema::hasColumn('paiements', 'id_auteur')
            && Schema::hasColumn('paiements', 'part_auteur');
        $hasPayoutTable = Schema::hasTable('versements');
        $hasDecisionTable = Schema::hasTable('decisions_moderation');
        $hasPayoutPreferences = Schema::hasColumn('utilisateurs', 'telephone_mobile_money') && Schema::hasColumn('utilisateurs', 'mode_mobile_money');
        // Keep readiness scoped to the action in each table row: a missing
        // moderation-history or Mobile Money preference must not disable author
        // settlements (and vice versa).
        $authorSettlementReady = $hasAuthorLedger && $hasPayoutTable
            && collect(['id_destinataire', 'role_destinataire', 'montant', 'statut', 'fedapay_transaction_id', 'periode_revenu'])
                ->every(fn ($column) => Schema::hasColumn('versements', $column));
        $moderatorSettlementReady = $hasPayoutTable && $hasPayoutPreferences
            && collect(['id_destinataire', 'role_destinataire', 'montant', 'statut', 'telephone_destinataire', 'mode_fedapay', 'date_demande'])
                ->every(fn ($column) => Schema::hasColumn('versements', $column));
        $percentage = max(0, min(100, (float) config('finance.author_share_percentage', 40)));

        $auteurs = Utilisateur::whereHas('role', fn ($query) => $query->where('nom', 'Auteur'))
            ->orderBy('nom')->orderBy('prenom')->get();
        if ($hasAuthorLedger) {
            $ventes = Paiement::query()->where('statut', 'success')->whereNotNull('id_auteur')
                ->selectRaw('id_auteur, COUNT(*) as ventes_count, COALESCE(SUM(montant), 0) as ventes_brutes, COALESCE(SUM(part_auteur), 0) as part_auteur')
                ->groupBy('id_auteur')->get()->keyBy('id_auteur');
        } else {
            $ventes = Paiement::query()->join('contenus', 'paiements.id_contenu', '=', 'contenus.id_contenu')
                ->where('paiements.statut', 'success')->where('contenus.premium', true)->whereNotNull('contenus.id_auteur')
                ->selectRaw('contenus.id_auteur, COUNT(paiements.id_paiement) as ventes_count, COALESCE(SUM(paiements.montant), 0) as ventes_brutes')
                ->groupBy('contenus.id_auteur')->get()
                ->each(fn ($sale) => $sale->part_auteur = round((float) $sale->ventes_brutes * $percentage / 100, 2))
                ->keyBy('id_auteur');
        }
        $monthlyAuthorShares = $hasAuthorLedger
            ? Paiement::query()->where('statut', 'success')->whereNotNull('id_auteur')
                ->whereBetween('date_paiement', [now()->startOfMonth(), now()->endOfMonth()])
                ->selectRaw('id_auteur, COALESCE(SUM(part_auteur), 0) as revenu_mois')
                ->groupBy('id_auteur')->get()->keyBy('id_auteur')
            : collect();
        $hasPayoutStatus = $hasPayoutTable && Schema::hasColumn('versements', 'statut');
        $versementsAuteurs = $hasPayoutStatus
            ? Versement::where('role_destinataire', 'Auteur')->where('statut', 'sent')->selectRaw('id_destinataire, COALESCE(SUM(montant), 0) as total_verse')->groupBy('id_destinataire')->get()->keyBy('id_destinataire')
            : collect();

        $reservationsAuteurs = $hasPayoutStatus
            ? Versement::where('role_destinataire', 'Auteur')->where('statut', 'processing')->selectRaw('id_destinataire, COALESCE(SUM(montant), 0) as reserve')->groupBy('id_destinataire')->get()->keyBy('id_destinataire')
            : collect();
        $auteurs->each(function ($auteur) use ($ventes, $monthlyAuthorShares, $versementsAuteurs, $reservationsAuteurs) {
            $sales = $ventes->get($auteur->id_utilisateur);
            $auteur->ventes_count = (int) ($sales->ventes_count ?? 0);
            $auteur->ventes_brutes = (float) ($sales->ventes_brutes ?? 0);
            $auteur->part_auteur = (float) ($sales->part_auteur ?? 0);
            $auteur->revenu_mois = (float) ($monthlyAuthorShares->get($auteur->id_utilisateur)->revenu_mois ?? 0);
            $auteur->total_verse = (float) ($versementsAuteurs->get($auteur->id_utilisateur)->total_verse ?? 0);
            $auteur->reserve = (float) ($reservationsAuteurs->get($auteur->id_utilisateur)->reserve ?? 0);
            $auteur->solde_a_verser = max(0, $auteur->part_auteur - $auteur->total_verse - $auteur->reserve);
        });

        $moderateurs = Utilisateur::whereHas('role', fn ($query) => $query->where('nom', 'Modérateur'))
            ->orderBy('nom')->orderBy('prenom')->get();
        $decisions = $hasDecisionTable
            ? DecisionModeration::query()->selectRaw("id_moderateur, SUM(CASE WHEN statut_decision = 'Bon' THEN 1 ELSE 0 END) as valides, SUM(CASE WHEN statut_decision = 'Médiocre' THEN 1 ELSE 0 END) as rejetes")->groupBy('id_moderateur')->get()->keyBy('id_moderateur')
            : Contenu::whereNotNull('id_moderateur')->selectRaw("id_moderateur, SUM(CASE WHEN statut = 'Bon' THEN 1 ELSE 0 END) as valides, SUM(CASE WHEN statut = 'Médiocre' THEN 1 ELSE 0 END) as rejetes")->groupBy('id_moderateur')->get()->keyBy('id_moderateur');
        $versementsModerateurs = $hasPayoutStatus
            ? Versement::where('role_destinataire', 'Modérateur')->where('statut', 'sent')->selectRaw('id_destinataire, COALESCE(SUM(montant), 0) as total_verse')->groupBy('id_destinataire')->get()->keyBy('id_destinataire')
            : collect();

        $moderateurs->each(function ($moderateur) use ($decisions, $versementsModerateurs) {
            $moderateur->decisions = $decisions->get($moderateur->id_utilisateur);
            $moderateur->total_verse = (float) ($versementsModerateurs->get($moderateur->id_utilisateur)->total_verse ?? 0);
        });

        $totaux = [
            'ventes' => (int) $ventes->sum('ventes_count'),
            'encaissements' => (float) $ventes->sum('ventes_brutes'),
            'parts_auteur' => (float) $ventes->sum('part_auteur'),
            'versements' => $hasPayoutStatus ? (float) Versement::where('statut', 'sent')->sum('montant') : 0,
        ];
        $versementsRecents = $hasPayoutStatus
            ? Versement::with(['destinataire', 'administrateur'])->latest('created_at')->limit(20)->get()
            : collect();

        return view('admin.versements.index', compact('auteurs', 'moderateurs', 'totaux', 'versementsRecents', 'authorSettlementReady', 'moderatorSettlementReady'));
    }

    /** Start a merchant-side Sandbox checkout and record its outcome in Danxomè. */
    public function sandboxPayment(Request $request, int $userId)
    {
        abort_unless(config('fedapay.environment') === 'sandbox', 404);
        abort_if(!config('finance.allow_anytime_settlements', true)
            && !now('Africa/Porto-Novo')->isLastOfMonth(), 422,
            'Les règlements sont autorisés uniquement le dernier jour du mois.');
        abort_unless(Schema::hasTable('versements')
            && Schema::hasColumn('versements', 'statut')
            && Schema::hasColumn('versements', 'fedapay_transaction_id')
            && Schema::hasColumn('versements', 'periode_revenu')
            && Schema::hasColumn('paiements', 'id_auteur')
            && Schema::hasColumn('paiements', 'part_auteur'), 503, 'Appliquez la migration du registre de règlements Sandbox.');

        $settlement = DB::transaction(function () use ($userId) {
            $author = Utilisateur::whereKey($userId)->lockForUpdate()->firstOrFail();
            abort_unless($author->role?->nom === 'Auteur', 404);

            $inProgress = Versement::where('id_destinataire', $author->id_utilisateur)
                ->where('role_destinataire', 'Auteur')->where('statut', 'processing')->exists();
            abort_if($inProgress, 422, 'Un règlement est déjà en attente pour cet auteur.');

            $earned = (float) Paiement::where('statut', 'success')->where('id_auteur', $author->id_utilisateur)->sum('part_auteur');
            $committed = (float) Versement::where('id_destinataire', $author->id_utilisateur)
                ->where('role_destinataire', 'Auteur')->whereIn('statut', ['sent', 'processing'])->sum('montant');
            $available = min(500000, floor(max(0, $earned - $committed)));
            abort_if($available < 1000, 422, 'Le solde disponible doit atteindre 1 000 XOF. Les revenus restent cumulés.');

            return Versement::create([
                'id_destinataire' => $author->id_utilisateur,
                'role_destinataire' => 'Auteur',
                'id_admin' => auth()->user()->id_utilisateur,
                'montant' => $available,
                'devise' => 'XOF',
                'methode' => 'FedaPay Sandbox · simulation de règlement',
                'note' => 'Transaction Sandbox initiée par l’administration. Aucun transfert réel vers l’auteur.',
                'statut' => 'processing',
                'date_demande' => now(),
                'periode_revenu' => now()->format('Y-m'),
            ]);
        });

        try {
            $fedapay = app(FedaPaySandboxSettlementService::class);
            $checkout = $fedapay->checkoutUrl($settlement, auth()->user());
            return redirect()->away($checkout['url']);
        } catch (\Throwable $exception) {
            $settlement->forceFill([
                // If FedaPay already created a transaction, keep the balance reserved
                // until a later status check proves that it failed.
                'statut' => $settlement->fedapay_transaction_id ? 'processing' : 'failed',
                'erreur_fedapay' => mb_substr($exception->getMessage(), 0, 1000),
                'date_traitement' => now(),
            ])->save();
            Log::warning('FedaPay sandbox settlement initialization failed', ['versement_id' => $settlement->id_versement, 'error' => $exception->getMessage()]);

            return redirect()->route('admin.versements.index')->with('error', 'La transaction Sandbox n’a pas pu démarrer : ' . $exception->getMessage());
        }
    }

    public function refreshSandbox(Versement $versement)
    {
        abort_unless(config('fedapay.environment') === 'sandbox', 404);
        abort_unless($versement->role_destinataire === 'Auteur' && $versement->fedapay_transaction_id, 404);

        try {
            $fedapay = app(FedaPaySandboxSettlementService::class);
            $transaction = $fedapay->fetchTransaction($versement->fedapay_transaction_id);
            $status = strtolower((string) ($transaction['status'] ?? ''));
            $currency = data_get($transaction, 'currency.iso', data_get($transaction, 'currency'));
            abort_unless((int) ($transaction['amount'] ?? 0) === (int) $versement->montant && strtoupper((string) $currency) === 'XOF', 400);

            if ($status === 'approved') {
                $versement->forceFill(['statut' => 'sent', 'fedapay_statut' => $status, 'date_traitement' => now(), 'date_versement' => now(), 'erreur_fedapay' => null])->save();
                return redirect()->route('admin.versements.index')->with('success', 'Paiement Sandbox confirmé et inscrit dans l’historique Danxomè.');
            }
            if (in_array($status, ['canceled', 'declined', 'failed'], true)) {
                $versement->forceFill(['statut' => 'failed', 'fedapay_statut' => $status, 'date_traitement' => now(), 'erreur_fedapay' => 'Transaction Sandbox ' . $status . '.'])->save();
                return redirect()->route('admin.versements.index')->with('error', 'La transaction Sandbox a échoué ou a été annulée.');
            }

            $versement->forceFill(['fedapay_statut' => $status ?: 'pending'])->save();
            return redirect()->route('admin.versements.index')->with('info', 'La transaction est toujours en attente chez FedaPay.');
        } catch (\Throwable $exception) {
            return redirect()->route('admin.versements.index')->with('error', 'Vérification impossible : ' . $exception->getMessage());
        }
    }

    /** Public FedaPay return URL. Status is accepted only after a server-side API lookup. */
    public function sandboxCallback(Request $request)
    {
        abort_unless(config('fedapay.environment') === 'sandbox', 404);
        $transactionId = $request->query('id', $request->query('transaction_id'));
        abort_unless(is_scalar($transactionId) && preg_match('/^[A-Za-z0-9_-]{1,80}$/D', (string) $transactionId), 404);

        $settlement = Versement::where('fedapay_transaction_id', (string) $transactionId)->firstOrFail();
        try {
            $fedapay = app(FedaPaySandboxSettlementService::class);
            $transaction = $fedapay->fetchTransaction((string) $transactionId);
            $status = strtolower((string) ($transaction['status'] ?? ''));
            $currency = data_get($transaction, 'currency.iso', data_get($transaction, 'currency'));
            abort_unless((int) ($transaction['amount'] ?? 0) === (int) $settlement->montant
                && strtoupper((string) $currency) === 'XOF', 400, 'Les détails FedaPay ne correspondent pas au règlement.');

            if ($status === 'approved') {
                $settlement->forceFill([
                    'statut' => 'sent',
                    'fedapay_statut' => $status,
                    'date_traitement' => now(),
                    'date_versement' => now(),
                    'erreur_fedapay' => null,
                    'note' => 'Paiement de test confirmé. Crédit inscrit au registre Danxomè ; aucun transfert réel vers l’auteur.',
                ])->save();
                return redirect()->route('home')->with('success', 'Paiement Sandbox confirmé : le règlement de test est visible dans l’espace de l’auteur. Aucun argent réel n’a été transféré.');
            }

            if (in_array($status, ['canceled', 'declined', 'failed'], true)) {
                $settlement->forceFill([
                    'statut' => 'failed',
                    'fedapay_statut' => $status,
                    'date_traitement' => now(),
                    'erreur_fedapay' => 'Transaction Sandbox ' . $status . '.',
                ])->save();
                return redirect()->route('home')->with('error', 'La transaction Sandbox a échoué ou a été annulée. Aucun règlement n’a été comptabilisé.');
            }

            $settlement->forceFill(['fedapay_statut' => $status ?: 'pending'])->save();
            return redirect()->route('home')->with('warning', 'La transaction Sandbox est encore en attente de confirmation.');
        } catch (\Throwable $exception) {
            Log::warning('FedaPay sandbox settlement callback verification failed', ['versement_id' => $settlement->id_versement, 'error' => $exception->getMessage()]);
            return redirect()->route('home')->with('error', 'FedaPay n’a pas encore confirmé cette transaction. Consultez son statut avant de réessayer.');
        }
    }

    public function store(Request $request)
    {
        if (!Schema::hasTable('versements') || !Schema::hasColumn('versements', 'statut') || !Schema::hasColumn('paiements', 'id_auteur')
            || !Schema::hasColumn('utilisateurs', 'telephone_mobile_money') || !Schema::hasColumn('utilisateurs', 'mode_mobile_money')) {
            return redirect()->route('admin.versements.index')->with('error', 'Appliquez les migrations financières et de coordonnées Mobile Money avant d’inscrire les versements.');
        }

        $validated = $request->validate([
            'id_destinataire' => ['required', 'integer', 'exists:utilisateurs,id_utilisateur'],
            'role_destinataire' => ['required', 'in:Modérateur'],
            'montant' => ['required_if:role_destinataire,Modérateur', 'prohibited_if:role_destinataire,Auteur', 'integer', 'min:1000', 'max:500000'],
            'telephone_destinataire' => ['required', 'string', 'max:30'],
            'mode_fedapay' => ['required', 'in:mtn_open,moov,sbin'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        $telephone = FedaPayPayoutService::normalizeBeninPhone($validated['telephone_destinataire']);
        if (!$telephone) {
            throw ValidationException::withMessages(['telephone_destinataire' => 'Saisissez un numéro béninois de 8 chiffres, par exemple +229 97 00 00 00.']);
        }

        $destinataire = Utilisateur::whereKey($validated['id_destinataire'])->firstOrFail();
        abort_unless($destinataire->role?->nom === $validated['role_destinataire'], 422, 'Le rôle du bénéficiaire ne correspond pas.');
        $destinataire->forceFill([
            'telephone_mobile_money' => $telephone,
            'mode_mobile_money' => $validated['mode_fedapay'],
        ])->save();

        if ($validated['role_destinataire'] === 'Auteur') {
            $earned = (float) Paiement::where('statut', 'success')->where('id_auteur', $destinataire->id_utilisateur)->sum('part_auteur');
            $reserved = (float) Versement::where('role_destinataire', 'Auteur')->where('id_destinataire', $destinataire->id_utilisateur)
                ->whereIn('statut', ['requested', 'processing', 'sent'])->sum('montant');
            $amount = min(500000, floor(max(0, $earned - $reserved)));
        } else {
            $amount = (int) $validated['montant'];
        }

        if ($amount < 1000 || $amount > 500000) {
            throw ValidationException::withMessages(['montant' => 'Le versement mensuel doit être compris entre 1 000 et 500 000 XOF. Le solde auteur reste cumulable jusqu’au seuil.']);
        }

        $versement = Versement::create([
            'id_destinataire' => $destinataire->id_utilisateur,
            'role_destinataire' => $validated['role_destinataire'],
            'id_admin' => auth()->user()->id_utilisateur,
            'montant' => $amount,
            'devise' => 'XOF',
            'telephone_destinataire' => $telephone,
            'mode_fedapay' => $validated['mode_fedapay'],
            'methode' => 'FedaPay · ' . $validated['mode_fedapay'],
            'note' => trim(($validated['note'] ?? '') . ' Demande enregistrée ; Payouts FedaPay suspendus.'),
            'statut' => 'requested',
            'date_demande' => now(),
        ]);

        return redirect()->route('admin.versements.index')->with('success', 'La demande a été ajoutée au registre. Aucun transfert ne sera lancé tant que FedaPay Payouts reste suspendu.');
    }

    public function refresh(Versement $versement, FedaPayPayoutService $fedapay)
    {
        try {
            $status = $fedapay->refresh($versement);
            return redirect()->route('admin.versements.index')->with('success', 'Statut FedaPay actualisé : ' . $status . '.');
        } catch (\Throwable $exception) {
            return redirect()->route('admin.versements.index')->with('error', $exception->getMessage());
        }
    }

    public function approve(Versement $versement)
    {
        abort(503, 'FedaPay a suspendu Payouts. Cette demande ne peut pas être approuvée comme transfert tant que le service n’est pas rétabli.');
    }
}
