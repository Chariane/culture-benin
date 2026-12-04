<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Paiement;
use App\Models\Versement;
use App\Services\FedaPayPayoutService;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class VersementController extends Controller
{
    public function auteur()
    {
        return $this->history('Auteur', 'auteur.layout', 'Content', 'Récapitulatif des ventes premium');
    }

    public function moderateur()
    {
        return $this->history('Modérateur', 'moderateur.layout', 'content', 'Historique de mes versements');
    }

    public function request(Request $request, string $role)
    {
        abort_unless(in_array($role, ['Auteur', 'Modérateur'], true), 404);
        abort_unless(Auth::user()->role?->nom === $role, 403);
        abort_if($role === 'Auteur', 403, 'Les règlements des auteurs sont déclenchés par l’administration depuis le compte FedaPay Sandbox.');

        if (!Schema::hasTable('versements') || !Schema::hasColumn('versements', 'statut')) {
            return back()->with('error', 'Le registre de versements FedaPay n’est pas encore installé.');
        }
        if (!Schema::hasColumn('utilisateurs', 'telephone_mobile_money') || !Schema::hasColumn('utilisateurs', 'mode_mobile_money')) {
            return back()->with('error', 'Appliquez la migration des coordonnées Mobile Money avant d’enregistrer votre numéro.');
        }

        $validated = $request->validate([
            'telephone_destinataire' => ['required', 'string', 'max:30'],
            'mode_fedapay' => ['required', 'in:mtn_open,moov,sbin'],
            'montant' => [$role === 'Auteur' ? 'prohibited' : 'required', 'numeric', 'integer', 'min:1000', 'max:500000'],
        ]);
        $telephone = FedaPayPayoutService::normalizeBeninPhone($validated['telephone_destinataire']);
        if (!$telephone) {
            return back()->withErrors(['telephone_destinataire' => 'Saisissez un numéro béninois de 8 chiffres, par exemple +229 97 00 00 00.'])->withInput();
        }
        $user = Auth::user();
        $user->forceFill([
            'telephone_mobile_money' => $telephone,
            'mode_mobile_money' => $validated['mode_fedapay'],
        ])->save();
        $userId = Auth::user()->id_utilisateur;

        $alreadyInFlight = Versement::where('id_destinataire', $userId)->where('role_destinataire', $role)
            ->whereIn('statut', ['requested', 'processing'])->exists();
        if ($alreadyInFlight) {
            return back()->with('error', 'Une demande de versement est déjà en attente ou en cours.');
        }

        $amount = $role === 'Auteur' ? $this->authorAvailableBalance($userId) : (float) $validated['montant'];
        $amount = min(500000, floor($amount));
        if ($role === 'Auteur' && $amount < 1000) {
            return back()->with('success', 'Vos coordonnées Mobile Money sont enregistrées. Votre part de ventes se cumulera et sera inscrite automatiquement au versement mensuel dès 1 000 XOF.');
        }
        if ($amount < 1000) {
            return back()->with('error', $role === 'Auteur'
                ? 'Le versement est déclenché à partir de 1 000 XOF. Votre solde reste cumulé pour une prochaine échéance.'
                : 'Le montant demandé doit atteindre le minimum mensuel de 1 000 XOF.');
        }
        if ($amount > 500000) {
            return back()->with('error', 'Une demande ne peut pas dépasser 500 000 XOF.');
        }

        Versement::create([
            'id_destinataire' => $userId,
            'role_destinataire' => $role,
            'montant' => $amount,
            'devise' => 'XOF',
            'telephone_destinataire' => $telephone,
            'mode_fedapay' => $validated['mode_fedapay'],
            'methode' => 'FedaPay · ' . $validated['mode_fedapay'],
            'statut' => 'requested',
            'date_demande' => now(),
            'note' => $role === 'Auteur' ? 'Demande auteur; paiement à l’échéance mensuelle.' : 'Demande modérateur en attente d’approbation administrative pour l’échéance mensuelle.',
        ]);

        return back()->with('success', 'Votre demande de versement de ' . number_format($amount, 0, ',', ' ') . ' XOF est enregistrée. Les demandes approuvées sont traitées en fin de mois, à partir de 1 000 XOF.');
    }

    private function authorAvailableBalance(int $userId): float
    {
        $sales = Paiement::query()->where('statut', 'success');
        if (Schema::hasColumn('paiements', 'id_auteur') && Schema::hasColumn('paiements', 'part_auteur')) {
            $earned = (float) (clone $sales)->where('id_auteur', $userId)->sum('part_auteur');
        } else {
            $gross = (float) (clone $sales)->whereHas('contenu', fn ($query) => $query->where('id_auteur', $userId)->where('premium', true))->sum('montant');
            $earned = round($gross * max(0, min(100, (float) config('finance.author_share_percentage', 40))) / 100, 2);
        }

        $reserved = (float) Versement::where('id_destinataire', $userId)->where('role_destinataire', 'Auteur')
            ->whereIn('statut', ['requested', 'processing', 'sent'])->sum('montant');

        return max(0, $earned - $reserved);
    }

    private function history(string $role, string $layout, string $section, string $title)
    {
        $userId = Auth::user()->id_utilisateur;
        $hasPayoutTable = Schema::hasTable('versements');
        $hasPayoutStatus = $hasPayoutTable && Schema::hasColumn('versements', 'statut');
        $hasAuthorLedger = Schema::hasColumn('paiements', 'id_auteur') && Schema::hasColumn('paiements', 'part_auteur');
        $versements = $hasPayoutStatus
            ? Versement::with('administrateur')->where('id_destinataire', $userId)->where('role_destinataire', $role)->latest('date_versement')->paginate(15, ['*'], 'versements_page')
            : new LengthAwarePaginator([], 0, 15, 1, ['path' => request()->url(), 'query' => request()->query(), 'pageName' => 'versements_page']);
        $totalVerse = $hasPayoutStatus
            ? (float) Versement::where('id_destinataire', $userId)->where('role_destinataire', $role)->where('statut', 'sent')->sum('montant')
            : 0;
        $sales = collect();
        $totalEarned = 0;
        $grossSales = 0;
        $monthlyEarned = 0;

        if ($role === 'Auteur') {
            $salesQuery = Paiement::query()->where('statut', 'success');
            if ($hasAuthorLedger) {
                $salesQuery->where('id_auteur', $userId);
            } else {
                $salesQuery->whereHas('contenu', fn ($query) => $query->where('id_auteur', $userId)->where('premium', true));
            }
            $sales = (clone $salesQuery)->with('contenu')->latest('date_paiement')->paginate(15, ['*'], 'ventes_page');
            $grossSales = (float) (clone $salesQuery)->sum('montant');
            $percentage = max(0, min(100, (float) config('finance.author_share_percentage', 40)));
            $totalEarned = $hasAuthorLedger
                ? (float) (clone $salesQuery)->sum('part_auteur')
                : round($grossSales * $percentage / 100, 2);
            $monthQuery = (clone $salesQuery)->whereBetween('date_paiement', [now()->startOfMonth(), now()->endOfMonth()]);
            $monthlyEarned = $hasAuthorLedger
                ? (float) $monthQuery->sum('part_auteur')
                : round((float) $monthQuery->sum('montant') * $percentage / 100, 2);
            if (!$hasAuthorLedger) {
                $sales->getCollection()->each(fn ($sale) => $sale->part_auteur = round((float) $sale->montant * $percentage / 100, 2));
            }
        }

        $pendingAmount = $hasPayoutStatus
            ? (float) Versement::where('id_destinataire', $userId)->where('role_destinataire', $role)
                ->whereIn('statut', $role === 'Auteur' ? ['processing'] : ['requested', 'processing'])->sum('montant')
            : 0;
        $balance = max(0, $totalEarned - $totalVerse - $pendingAmount);
        $hasPayoutPreferences = Schema::hasColumn('utilisateurs', 'telephone_mobile_money') && Schema::hasColumn('utilisateurs', 'mode_mobile_money');
        $migrationsRequired = !$hasPayoutStatus || ($role === 'Auteur' && !$hasAuthorLedger) || ($role === 'Modérateur' && !$hasPayoutPreferences);

        return view('shared.finances.history', compact(
            'role', 'layout', 'section', 'title', 'versements', 'totalVerse', 'sales', 'totalEarned', 'monthlyEarned', 'grossSales', 'balance', 'pendingAmount', 'migrationsRequired'
        ));
    }
}
