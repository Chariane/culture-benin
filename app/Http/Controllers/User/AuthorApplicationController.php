<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\DemandeAuteur;
use App\Services\AuthorApplicationMessenger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class AuthorApplicationController extends Controller
{
    private const DOMAINS = [
        'histoire', 'arts_artisanat', 'langues_oralite', 'patrimoine',
        'photographie_video', 'recherche_enseignement', 'actualites_societe', 'autre',
    ];

    public function create()
    {
        $user = auth()->user()->load('role');
        $application = DemandeAuteur::where('id_utilisateur', $user->id_utilisateur)->latest()->first();

        if (($user->role->nom ?? null) === 'Auteur') {
            if ($application && $application->statut === 'approved') {
                $domains = self::domainLabels();
                return view('user.author-applications.status', compact('user', 'application', 'domains'));
            }

            return redirect()->route('auteur.dashboard')->with('success', 'Vous disposez déjà d’un espace auteur.');
        }

        abort_if(in_array($user->role->nom ?? null, ['Administrateur', 'Modérateur']), 403);

        if ($application && in_array($application->statut, ['pending', 'approved'], true)) {
            $domains = self::domainLabels();
            return view('user.author-applications.status', compact('user', 'application', 'domains'));
        }

        $domains = self::domainLabels();
        return view('user.author-applications.create', compact('user', 'application', 'domains'));
    }

    public function store(Request $request, AuthorApplicationMessenger $messenger)
    {
        $user = $request->user()->load('role');

        if (($user->role->nom ?? null) === 'Auteur') {
            return redirect()->route('auteur.dashboard')->with('success', 'Vous disposez déjà d’un espace auteur.');
        }

        abort_if(in_array($user->role->nom ?? null, ['Administrateur', 'Modérateur']), 403);

        $validated = $request->validate([
            'email_contact' => ['required', 'email', 'max:255'],
            'telephone' => ['nullable', 'string', 'max:40'],
            'profession' => ['nullable', 'string', 'max:160'],
            'ville' => ['nullable', 'string', 'max:120'],
            'domaines' => ['required', 'array', 'min:1', 'max:5'],
            'domaines.*' => ['required', 'string', 'distinct', 'in:' . implode(',', self::DOMAINS)],
            'presentation' => ['required', 'string', 'min:80', 'max:3000'],
            'motivation' => ['required', 'string', 'min:100', 'max:3000'],
            'experience' => ['nullable', 'string', 'max:3000'],
            'liens_portfolio' => ['nullable', 'array', 'max:5'],
            'liens_portfolio.*' => ['nullable', 'url', 'max:2048'],
            'consentement' => ['accepted'],
        ], [
            'domaines.min' => 'Choisissez au moins un domaine de contribution.',
            'presentation.min' => 'Présentez-vous en au moins 80 caractères pour aider l’équipe à vous connaître.',
            'motivation.min' => 'Votre motivation doit comporter au moins 100 caractères.',
            'consentement.accepted' => 'Vous devez confirmer l’exactitude de votre dossier.',
        ]);

        $application = DB::transaction(function () use ($user, $validated) {
            $lockedUser = $user->newQuery()->whereKey($user->id_utilisateur)->lockForUpdate()->firstOrFail();
            $pendingExists = DemandeAuteur::where('id_utilisateur', $lockedUser->id_utilisateur)
                ->where('statut', 'pending')->exists();

            if ($pendingExists) {
                throw ValidationException::withMessages([
                    'application' => 'Une demande est déjà en cours d’examen. Vous pourrez suivre son évolution depuis cette page.',
                ]);
            }

            $links = array_values(array_filter($validated['liens_portfolio'] ?? []));

            return DemandeAuteur::create([
                'id_utilisateur' => $lockedUser->id_utilisateur,
                'email_contact' => $validated['email_contact'],
                'telephone' => $validated['telephone'] ?? null,
                'profession' => $validated['profession'] ?? null,
                'ville' => $validated['ville'] ?? null,
                'domaines' => array_values(array_unique($validated['domaines'])),
                'presentation' => $validated['presentation'],
                'motivation' => $validated['motivation'],
                'experience' => $validated['experience'] ?? null,
                'liens_portfolio' => $links ?: null,
                'consentement' => true,
                'statut' => 'pending',
            ]);
        });

        $application->load('utilisateur');
        $reviewerEmailsSent = $messenger->notifyReviewers($application);
        $applicantEmailSent = $messenger->notifyApplicantSubmitted($application);

        $redirect = redirect()->route('auteur.demande.create');
        if (! $applicantEmailSent || ! $reviewerEmailsSent) {
            return $redirect->with('warning', 'Votre demande est enregistrée et visible dans les notifications. Un courriel n’a pas pu être remis ; vérifiez votre adresse ou contactez l’équipe.');
        }

        return $redirect->with('success', 'Votre demande est transmise. Vous recevrez la décision par courriel et dans vos notifications.');
    }

    private static function domainLabels(): array
    {
        return [
            'histoire' => 'Histoire et mémoires',
            'arts_artisanat' => 'Arts, artisanat et pratiques culturelles',
            'langues_oralite' => 'Langues, oralité et littérature',
            'patrimoine' => 'Patrimoine matériel et immatériel',
            'photographie_video' => 'Photographie, audio et vidéo',
            'recherche_enseignement' => 'Recherche et enseignement',
            'actualites_societe' => 'Actualités et vie de société',
            'autre' => 'Autre domaine culturel',
        ];
    }
}
