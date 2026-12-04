<?php

namespace App\Services;

use App\Models\Contenu;
use App\Models\Notification;
use App\Models\ParcoursCulturel;
use App\Models\Utilisateur;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Throwable;

class EditorialReviewMessenger
{
    public function notifyReviewersAboutContent(Contenu $content): bool
    {
        $content->loadMissing('auteur');
        $name = trim(($content->auteur?->prenom ?? '') . ' ' . ($content->auteur?->nom ?? '')) ?: 'Un auteur';
        $urlForRole = fn (string $role) => $role === 'Modérateur'
            ? route('moderateur.contenus.show', $content)
            : route('admin.contenus.edit', $content);

        return $this->notifyReviewers(
            'nouveau_contenu_a_valider',
            'Nouveau contenu à examiner',
            "{$name} a soumis « {$content->titre} » pour validation.",
            fn (string $role) => $urlForRole($role),
            "Un auteur a soumis le contenu « {$content->titre} » pour validation."
        );
    }

    public function notifyReviewersAboutItinerary(ParcoursCulturel $itinerary): bool
    {
        $itinerary->loadMissing('createur');
        $name = trim(($itinerary->createur?->prenom ?? '') . ' ' . ($itinerary->createur?->nom ?? '')) ?: 'Un auteur';

        return $this->notifyReviewers(
            'nouveau_parcours_a_valider',
            'Nouveau parcours à examiner',
            "{$name} a soumis « {$itinerary->titre} » pour validation.",
            fn (string $role) => route($role === 'Modérateur' ? 'moderateur.parcours.edit' : 'admin.parcours.edit', $itinerary),
            "Un auteur a soumis le parcours « {$itinerary->titre} » pour validation."
        );
    }

    public function notifyContentDecision(Contenu $content): bool
    {
        $content->loadMissing('auteur');
        if (! $content->auteur) {
            return false;
        }

        $approved = $content->statut === 'Bon';
        $title = $approved ? 'Votre contenu est validé' : 'Votre contenu est à reprendre';
        $message = $approved
            ? "Votre contenu « {$content->titre} » a été validé et est maintenant publié."
            : "Votre contenu « {$content->titre} » n’a pas été retenu en l’état. Consultez le retour de l’équipe dans votre espace auteur.";
        $link = route('auteur.contenus.index');

        Notification::creer($content->auteur->id_utilisateur, 'decision_contenu', $title, $message, $link);

        return $this->sendEmail(
            $content->auteur->email,
            $title,
            "Bonjour {$content->auteur->prenom},\n\n{$message}\n\nConsulter mes contenus : {$link}\n\nL’équipe Danxomè"
        );
    }

    public function notifyItineraryDecision(ParcoursCulturel $itinerary): bool
    {
        $itinerary->loadMissing('createur');
        if (! $itinerary->createur) {
            return false;
        }

        $approved = $itinerary->statut === 'publie';
        $title = $approved ? 'Votre parcours est validé' : 'Votre parcours est à reprendre';
        $message = $approved
            ? "Votre parcours « {$itinerary->titre} » a été validé et est maintenant publié."
            : "Votre parcours « {$itinerary->titre} » n’a pas été retenu en l’état. Vous pouvez le modifier puis le soumettre à nouveau.";
        $link = route('auteur.parcours.index');

        Notification::creer($itinerary->createur->id_utilisateur, 'decision_parcours', $title, $message, $link);

        return $this->sendEmail(
            $itinerary->createur->email,
            $title,
            "Bonjour {$itinerary->createur->prenom},\n\n{$message}\n\nConsulter mes parcours : {$link}\n\nL’équipe Danxomè"
        );
    }

    private function notifyReviewers(string $type, string $title, string $message, callable $urlForRole, string $emailBody): bool
    {
        $reviewers = Utilisateur::whereHas('role', fn ($query) => $query->whereIn('nom', ['Administrateur', 'Modérateur']))
            ->with('role')
            ->get();
        $allEmailsSent = $reviewers->isNotEmpty();

        foreach ($reviewers as $reviewer) {
            $role = $reviewer->role->nom ?? '';
            $url = $urlForRole($role);
            Notification::creer($reviewer->id_utilisateur, $type, $title, $message, $url);
            $allEmailsSent = $this->sendEmail($reviewer->email, $title, $emailBody . "\n\nExaminer la proposition : {$url}") && $allEmailsSent;
        }

        return $allEmailsSent;
    }

    private function sendEmail(?string $email, string $subject, string $body): bool
    {
        if (! $email) {
            return false;
        }

        try {
            Mail::raw($body, fn ($message) => $message->to($email)->subject($subject));
            return true;
        } catch (Throwable $exception) {
            Log::warning('Courriel de modération impossible à envoyer.', [
                'email' => $email,
                'subject' => $subject,
                'error' => $exception->getMessage(),
            ]);

            return false;
        }
    }
}
