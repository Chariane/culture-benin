<?php

namespace App\Services;

use App\Models\DemandeAuteur;
use App\Models\Notification;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class AuthorApplicationMessenger
{
    public function notifyApplicantSubmitted(DemandeAuteur $application): bool
    {
        $title = 'Votre demande pour devenir auteur·e a été reçue';
        $message = 'Votre dossier a bien été transmis à l’équipe de Danxomè. Vous pouvez suivre son examen depuis votre compte.';
        $link = route('auteur.demande.create');

        Notification::creer($application->id_utilisateur, 'demande_auteur', $title, $message, $link);
        return $this->sendEmail(
            $application->email_contact,
            $title,
            "Bonjour {$application->utilisateur->prenom},\n\n" .
            "Nous avons bien reçu votre demande pour devenir auteur·e sur Danxomè. L’équipe éditoriale va l’examiner et vous communiquera sa décision par courriel et dans vos notifications.\n\n" .
            "Suivre ma demande : {$link}\n\nL’équipe Danxomè"
        );
    }

    public function notifyReviewers(DemandeAuteur $application): bool
    {
        $reviewers = Utilisateur::whereHas('role', fn ($query) => $query->whereIn('nom', ['Administrateur', 'Modérateur']))->get();
        $allEmailsSent = true;

        foreach ($reviewers as $reviewer) {
            $url = $reviewer->role->nom === 'Modérateur'
                ? route('moderateur.demandes-auteur.show', $application)
                : route('admin.demandes-auteur.show', $application);
            $title = 'Nouvelle demande pour devenir auteur·e';
            $message = $application->utilisateur->prenom . ' ' . $application->utilisateur->nom . ' a soumis une candidature à examiner.';

            Notification::creer($reviewer->id_utilisateur, 'demande_auteur', $title, $message, $url);

            $allEmailsSent = $this->sendEmail(
                $reviewer->email,
                $title,
                "Une nouvelle demande pour devenir auteur·e a été déposée par {$application->utilisateur->prenom} {$application->utilisateur->nom}.\n\n" .
                "Profession : " . ($application->profession ?: 'Non renseignée') . "\n" .
                "Domaines : " . implode(', ', $application->domaines ?? []) . "\n\n" .
                "Consulter et traiter la demande : {$url}"
            ) && $allEmailsSent;
        }

        return $allEmailsSent && $reviewers->isNotEmpty();
    }

    public function notifyApplicant(DemandeAuteur $application): bool
    {
        $accepted = $application->statut === 'approved';
        $title = $accepted ? 'Votre demande d’auteur·e est acceptée' : 'Réponse à votre demande d’auteur·e';
        $message = $accepted
            ? 'Votre candidature a été acceptée. Votre espace auteur est maintenant disponible.'
            : 'Votre candidature n’a pas été retenue pour le moment.';

        if ($application->motif_decision) {
            $message .= ' Motif : ' . $application->motif_decision;
        }

        Notification::creer(
            $application->id_utilisateur,
            'demande_auteur_resultat',
            $title,
            $message,
            route('auteur.demande.create')
        );

        return $this->sendApplicantDecisionEmail($application);
    }

    public function resendApplicantDecisionEmail(DemandeAuteur $application): bool
    {
        if (! in_array($application->statut, ['approved', 'rejected'], true)) {
            return false;
        }

        return $this->sendApplicantDecisionEmail($application);
    }

    private function sendApplicantDecisionEmail(DemandeAuteur $application): bool
    {
        $accepted = $application->statut === 'approved';
        $title = $accepted ? 'Votre demande d’auteur·e est acceptée' : 'Réponse à votre demande d’auteur·e';
        $message = $accepted
            ? 'Votre candidature a été acceptée. Votre espace auteur est maintenant disponible.'
            : 'Votre candidature n’a pas été retenue pour le moment.';

        if ($application->motif_decision) {
            $message .= ' Motif : ' . $application->motif_decision;
        }

        $emailMessage = "Bonjour {$application->utilisateur->prenom},\n\n" . $message . "\n\n";
        $emailMessage .= $accepted
            ? 'Vous pouvez dès maintenant accéder à votre espace auteur depuis votre compte Danxomè.'
            : 'Vous pourrez déposer une nouvelle demande après avoir enrichi votre dossier.';
        $emailMessage .= "\n\nL’équipe Danxomè";

        return $this->sendEmail($application->email_contact, $title, $emailMessage);
    }

    private function sendEmail(string $email, string $subject, string $body): bool
    {
        try {
            Mail::raw($body, fn ($message) => $message->to($email)->subject($subject));
            return true;
        } catch (Throwable $exception) {
            Log::warning('Impossible d’envoyer un courriel lié à une demande auteur.', [
                'email' => $email,
                'subject' => $subject,
                'error' => $exception->getMessage(),
            ]);
            return false;
        }
    }
}
