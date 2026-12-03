<?php

namespace App\Http\Controllers\Admin;

use App\Models\Contenu;
use App\Models\Paiement;
use App\Models\Utilisateur;
use App\Models\Versement;
use App\Services\FedaPayPayoutService;
use App\Models\DecisionModeration;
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
        $migrationsRequired = !$hasAuthorLedger || !$hasPayoutTable || !Schema::hasColumn('versements', 'statut') || !$hasDecisionTable || !$hasPayoutPreferences;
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
        $hasPayoutStatus = $hasPayoutTable && Schema::hasColumn('versements', 'statut');
        $versementsAuteurs = $hasPayoutStatus
            ? Versement::where('role_destinataire', 'Auteur')->where('statut', 'sent')->selectRaw('id_destinataire, COALESCE(SUM(montant), 0) as total_verse')->groupBy('id_destinataire')->get()->keyBy('id_destinataire')
            : collect();

        $reservationsAuteurs = $hasPayoutStatus
            ? Versement::where('role_destinataire', 'Auteur')->whereIn('statut', ['requested', 'processing'])->selectRaw('id_destinataire, COALESCE(SUM(montant), 0) as reserve')->groupBy('id_destinataire')->get()->keyBy('id_destinataire')
            : collect();
        $auteurs->each(function ($auteur) use ($ventes, $versementsAuteurs, $reservationsAuteurs) {
            $sales = $ventes->get($auteur->id_utilisateur);
            $auteur->ventes_count = (int) ($sales->ventes_count ?? 0);
            $auteur->ventes_brutes = (float) ($sales->ventes_brutes ?? 0);
            $auteur->part_auteur = (float) ($sales->part_auteur ?? 0);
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

        return view('admin.versements.index', compact('auteurs', 'moderateurs', 'totaux', 'versementsRecents', 'migrationsRequired'));
    }

    public function store(Request $request)
    {
        if (!Schema::hasTable('versements') || !Schema::hasColumn('versements', 'statut') || !Schema::hasColumn('paiements', 'id_auteur')
            || !Schema::hasColumn('utilisateurs', 'telephone_mobile_money') || !Schema::hasColumn('utilisateurs', 'mode_mobile_money')) {
            return redirect()->route('admin.versements.index')->with('error', 'Appliquez les migrations financières et de coordonnées Mobile Money avant d’inscrire les versements.');
        }

        $validated = $request->validate([
            'id_destinataire' => ['required', 'integer', 'exists:utilisateurs,id_utilisateur'],
            'role_destinataire' => ['required', 'in:Auteur,Modérateur'],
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
            'note' => trim(($validated['note'] ?? '') . ' Versement mensuel — traitement en fin de mois.'),
            'statut' => 'requested',
            'date_demande' => now(),
        ]);

        return redirect()->route('admin.versements.index')->with('success', 'Versement ajouté à l’échéance mensuelle. Il sera transmis à FedaPay en fin de mois si le montant atteint 1 000 XOF.');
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
        abort_unless($versement->role_destinataire === 'Modérateur' && $versement->statut === 'requested' && !$versement->id_admin, 422, 'Cette demande ne peut pas être approuvée.');
        abort_if((float) $versement->montant < 1000, 422, 'Le montant doit atteindre le seuil mensuel de 1 000 XOF.');

        $telephone = FedaPayPayoutService::normalizeBeninPhone((string) $versement->telephone_destinataire);
        abort_unless($telephone && in_array($versement->mode_fedapay, ['mtn_open', 'moov', 'sbin'], true), 422, 'Les coordonnées Mobile Money de cette demande sont invalides.');

        $versement->forceFill([
            'id_admin' => auth()->user()->id_utilisateur,
            'telephone_destinataire' => $telephone,
            'note' => trim(($versement->note ?? '') . ' Approuvé pour l’échéance mensuelle.'),
        ])->save();

        return redirect()->route('admin.versements.index')->with('success', 'Demande approuvée et inscrite au prochain traitement de fin de mois.');
    }
}
