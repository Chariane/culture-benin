<?php

use App\Http\Controllers\User\HomeController;
use App\Http\Controllers\User\ContenuController;
use App\Http\Controllers\User\LectureController;
use App\Http\Controllers\User\CommentaireController;
use App\Http\Controllers\User\LikeController;
use App\Http\Controllers\User\ProfilController;
use App\Http\Controllers\User\FavoriController;
use App\Http\Controllers\User\PaiementController;
use App\Http\Controllers\User\AbonnementController;
use App\Http\Controllers\User\NotificationController;
use App\Http\Controllers\User\RechercheController;
use App\Http\Controllers\User\HistoriqueController;
use App\Http\Controllers\User\BibliothequeController;
use App\Http\Controllers\User\RegionController;
use App\Http\Controllers\User\ParcoursCulturelController;
use App\Http\Controllers\User\AuteurController;
use App\Http\Controllers\User\AvisController;
use App\Http\Controllers\User\ShowcaseController;
use App\Http\Controllers\User\AuthorApplicationController as UserAuthorApplicationController;
use App\Http\Controllers\Admin\VersementController;


// Routes publiques
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/edition/recit/{slug}', [ShowcaseController::class, 'recit'])->name('showcase.recit');
Route::get('/edition/territoire/{slug}', [ShowcaseController::class, 'territoire'])->name('showcase.territoire');
Route::get('/edition/auteur/{slug}', [ShowcaseController::class, 'auteur'])->name('showcase.auteur');
Route::get('/regions', [RegionController::class, 'index'])->name('regions.index');
Route::get('/regions/{region}', [RegionController::class, 'show'])->name('regions.show');
Route::get('/regions/{region}/contents', [RegionController::class, 'contents'])->name('regions.contents');
Route::get('/parcours', [ParcoursCulturelController::class, 'index'])->name('parcours.index');
Route::get('/parcours/{parcour}', [ParcoursCulturelController::class, 'show'])->name('parcours.show');
Route::get('/auteurs', [AuteurController::class, 'index'])->name('auteurs.index');
Route::get('/auteurs/{auteur}', [AuteurController::class, 'show'])->name('auteurs.show');
Route::get('/contenus', [ContenuController::class, 'index'])->name('contenus.index');
Route::get('/contenus/type/{type}', [ContenuController::class, 'byType'])->name('contenus.by-type');
Route::post('/contenus/{contenu}/partage', [ContenuController::class, 'share'])->middleware('throttle:30,1')->name('contenus.share');
Route::get('/contenus/{contenu}', [ContenuController::class, 'show'])->name('contenus.show');

// Callback FedaPay (accessible sans auth - FedaPay appelle cette URL)
Route::get('/paiement/callback', [PaiementController::class, 'callback'])->name('paiement.callback');
Route::get('/fedapay/sandbox/versement/callback', [VersementController::class, 'sandboxCallback'])->middleware('throttle:30,1')->name('admin.versements.sandbox-callback');
Route::post('/paiement/webhook', [PaiementController::class, 'webhook'])->name('paiement.webhook');

// Routes protégées
Route::middleware(['auth', 'verified', 'account.active'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');

    // Lecture
    Route::get('/lecture/{contenu}', [LectureController::class, 'read'])->name('lecture.read');
    Route::post('/lecture/{contenu}/complete', [LectureController::class, 'markAsCompleted'])->name('lecture.complete');

    // Commentaires
    Route::post('/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
    Route::put('/commentaires/{commentaire}', [CommentaireController::class, 'update'])->name('commentaires.update');
    Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');


    // Favoris
    Route::get('/favoris', [FavoriController::class, 'index'])->name('favoris.index');
    Route::post('/favoris/toggle', [FavoriController::class, 'toggle'])->name('favoris.toggle');

    // Profil
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
    Route::get('/profil/security', [ProfilController::class, 'security'])->name('profil.security');
    Route::put('/profil/password', [ProfilController::class, 'updatePassword'])->middleware('throttle:5,1')->name('profil.password');
    Route::post('/profil/security/2fa', [ProfilController::class, 'beginTwoFactorSetup'])->middleware('throttle:5,1')->name('profil.2fa.enable');
    Route::post('/profil/security/2fa/confirm', [ProfilController::class, 'confirmTwoFactorSetup'])->middleware('throttle:5,1')->name('profil.2fa.confirm');
    Route::post('/profil/security/2fa/disable', [ProfilController::class, 'disableTwoFactor'])->middleware('throttle:5,1')->name('profil.2fa.disable');
    Route::get('/profil/activity', [ProfilController::class, 'activity'])->name('profil.activity');
    Route::get('/profil/notifications', [ProfilController::class, 'notifications'])->name('profil.notifications');
    Route::post('/profil/photo', [ProfilController::class, 'uploadPhoto'])->name('profil.photo');

    // Candidature au rôle d’auteur
    Route::get('/devenir-auteur', [UserAuthorApplicationController::class, 'create'])->name('auteur.demande.create');
    Route::post('/devenir-auteur', [UserAuthorApplicationController::class, 'store'])->name('auteur.demande.store');

    // Abonnements
    Route::get('/abonnements', [AbonnementController::class, 'index'])->name('abonnements.index');
    Route::post('/abonnements', [AbonnementController::class, 'subscribe'])->name('abonnements.subscribe');
    Route::delete('/abonnements/{auteur}', [AbonnementController::class, 'unsubscribe'])->name('abonnements.unsubscribe');

    // Historique
    Route::get('/historique', [HistoriqueController::class, 'index'])->name('historique.index');

    // Bibliothèque
    Route::get('/bibliotheque', [BibliothequeController::class, 'index'])->name('bibliotheque.index');
    Route::post('/bibliotheque/objectifs', [BibliothequeController::class, 'updateReadingGoals'])->name('bibliotheque.goals.update');

    //Avis
    Route::post('/avis', [AvisController::class, 'store'])->name('avis.store');

    // Paiements - CORRECTION DES ROUTES
    Route::get('/paiement/contenu/{id}', [PaiementController::class, 'showPaymentPage'])->name('paiement.page');
    Route::get('/paiement/direct/{id}', [PaiementController::class, 'directPayment'])->name('paiement.direct');
    Route::post('/paiement/process', [PaiementController::class, 'purchase'])->name('paiement.purchase');
    Route::get('/paiement/verifier/{transactionId}', [PaiementController::class, 'verifyPayment'])
        ->where('transactionId', '[A-Za-z0-9_-]+')->middleware('throttle:30,1')->name('paiement.verify');
    Route::get('/paiement/historique', [PaiementController::class, 'purchaseHistory'])->name('paiement.history');
    Route::get('/paiement/recu/{paiement}', [PaiementController::class, 'receipt'])->name('paiement.receipt');

    // Recherche
    Route::get('/recherche', [RechercheController::class, 'index'])->name('recherche.index');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::put('/notifications/{notification}/lire', [NotificationController::class, 'markAsRead'])->name('notifications.read');
});

// Routes API pour les fonctionnalités AJAX
Route::middleware(['auth', 'verified', 'account.active'])->prefix('api')->group(function () {
    Route::post('/historique/clear', [HistoriqueController::class, 'clearHistory']);
    Route::get('/notifications/unread', [NotificationController::class, 'unread']);
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead']);
    Route::put('/notifications/{notification}/read', [NotificationController::class, 'markAsRead']);
    Route::delete('/notifications/{notification}', [NotificationController::class, 'delete']);
    Route::delete('/notifications', [NotificationController::class, 'clearAll']);
    Route::get('/notifications/preferences', [NotificationController::class, 'preferences']);
    Route::post('/notifications/preferences', [NotificationController::class, 'updatePreferences']);
    Route::post('/likes/toggle', [LikeController::class, 'toggle']);
    Route::post('/favoris/toggle', [FavoriController::class, 'toggle']);
    Route::post('/abonnements', [AbonnementController::class, 'subscribe']);
    Route::delete('/abonnements/{auteur}', [AbonnementController::class, 'unsubscribe']);
    Route::post('/profil/photo', [ProfilController::class, 'uploadPhoto']);
    Route::get('/bibliotheque/collection/{collection}', [BibliothequeController::class, 'getCollection'])->name('bibliotheque.collection');
    Route::post('/bibliotheque/collections', [BibliothequeController::class, 'createCollection']);
    Route::post('/bibliotheque/collections/{collection}/contenus', [BibliothequeController::class, 'addToCollection']);
    Route::delete('/bibliotheque/collections/{collection}/contenus', [BibliothequeController::class, 'removeFromCollection']);
    Route::put('/bibliotheque/collections/{collection}', [BibliothequeController::class, 'updateCollection']);
    Route::delete('/bibliotheque/collections/{collection}', [BibliothequeController::class, 'deleteCollection']);
});

// Erreurs
Route::fallback(function () {
    return view('user.errors.404');
});
