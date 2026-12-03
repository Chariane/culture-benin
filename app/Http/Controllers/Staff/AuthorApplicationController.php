<?php

namespace App\Http\Controllers\Staff;

use App\Http\Controllers\Controller;
use App\Models\DemandeAuteur;
use App\Models\Role;
use App\Services\AuthorApplicationMessenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AuthorApplicationController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'pending');
        abort_unless(in_array($status, ['pending', 'approved', 'rejected'], true), 404);

        $applications = DemandeAuteur::with('utilisateur', 'decideur')
            ->where('statut', $status)
            ->latest()
            ->paginate(15)
            ->withQueryString();
        $counts = [
            'pending' => DemandeAuteur::where('statut', 'pending')->count(),
            'approved' => DemandeAuteur::where('statut', 'approved')->count(),
            'rejected' => DemandeAuteur::where('statut', 'rejected')->count(),
        ];

        return view($this->viewPrefix() . '.index', compact('applications', 'status', 'counts'));
    }

    public function show(DemandeAuteur $application)
    {
        $application->load('utilisateur', 'decideur');
        return view($this->viewPrefix() . '.show', compact('application'));
    }

    public function decide(Request $request, DemandeAuteur $application, AuthorApplicationMessenger $messenger)
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
            'motif_decision' => ['required_if:decision,rejected', 'nullable', 'string', 'min:20', 'max:2000'],
        ], [
            'motif_decision.required_if' => 'Expliquez à la personne pourquoi sa demande est rejetée.',
            'motif_decision.min' => 'Le motif doit contenir au moins 20 caractères.',
        ]);

        $decided = DB::transaction(function () use ($application, $validated, $request) {
            $lockedApplication = DemandeAuteur::whereKey($application->getKey())->lockForUpdate()->firstOrFail();

            if ($lockedApplication->statut !== 'pending') {
                return null;
            }

            $lockedApplication->statut = $validated['decision'];
            $lockedApplication->motif_decision = $validated['motif_decision'] ?? null;
            $lockedApplication->id_decideur = $request->user()->id_utilisateur;
            $lockedApplication->date_decision = now();
            $lockedApplication->save();

            if ($validated['decision'] === 'approved') {
                $authorRole = Role::where('nom', 'Auteur')->firstOrFail();
                $lockedApplication->utilisateur()->update(['id_role' => $authorRole->id]);
            }

            return $lockedApplication->fresh(['utilisateur', 'decideur']);
        });

        if (! $decided) {
            return redirect()->route($this->routePrefix() . '.index', ['status' => $application->fresh()->statut])
                ->with('error', 'Cette demande a déjà été traitée par un autre membre de l’équipe.');
        }

        $emailSent = $messenger->notifyApplicant($decided);
        $decisionLabel = $decided->statut === 'approved' ? 'acceptée' : 'rejetée';

        return redirect()->route($this->routePrefix() . '.show', $decided)
            ->with($emailSent ? 'success' : 'warning', $emailSent
                ? "La demande a été {$decisionLabel}. La personne a été informée par notification et par courriel."
                : "La demande a été {$decisionLabel} et une notification Danxomè a été créée, mais le courriel n’a pas pu être remis.");
    }

    public function resendEmail(DemandeAuteur $application, AuthorApplicationMessenger $messenger)
    {
        if (! in_array($application->statut, ['approved', 'rejected'], true)) {
            return back()->with('error', 'Une réponse doit être enregistrée avant de pouvoir renvoyer le courriel.');
        }

        $sent = $messenger->resendApplicantDecisionEmail($application->loadMissing('utilisateur'));

        return back()->with($sent ? 'success' : 'warning', $sent
            ? 'Le courriel de décision a été renvoyé à ' . $application->email_contact . '.'
            : 'Le courriel n’a pas pu être remis. Vérifiez le relais SMTP configuré par l’administration.');
    }

    private function routePrefix(): string
    {
        return auth()->user()->role->nom === 'Modérateur' ? 'moderateur.demandes-auteur' : 'admin.demandes-auteur';
    }

    private function viewPrefix(): string
    {
        return auth()->user()->role->nom === 'Modérateur'
            ? 'moderateur.author-applications'
            : 'admin.author-applications';
    }
}
