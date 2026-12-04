<?php
// app/Http\Controllers/User/PaiementController.php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Contenu;
use App\Models\Paiement;
use Illuminate\Http\Client\Response as HttpResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use FedaPay\Webhook;

class PaiementController extends Controller
{
    // Méthode pour afficher la page de paiement
    public function showPaymentPage($id)
    {
        $contenu = Contenu::where('statut', 'Bon')
            ->where('premium', true)
            ->findOrFail($id);
        
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')
                ->with('warning', 'Veuillez vous connecter pour acheter ce contenu.')
                ->with('redirect', route('paiement.page', $id));
        }
        
        // Vérifier si l'utilisateur a déjà un paiement SUCCESS pour ce contenu
        $successPurchase = Paiement::where('id_contenu', $contenu->id_contenu)
            ->where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->first();
        
        if ($successPurchase) {
            // Si déjà acheté, rediriger directement vers le contenu
            return redirect()->route('contenus.show', $contenu->id_contenu)
                ->with('info', 'Vous avez déjà acheté ce contenu.');
        }
        
        return view('user.paiements.payment-page', compact('contenu'));
    }
    
    // Méthode pour initier le paiement - SOLUTION 4
    public function purchase(Request $request)
    {
        $request->validate([
            'id_contenu' => 'required|exists:contenus,id_contenu',
        ]);
        
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')
                ->with('warning', 'Veuillez vous connecter pour effectuer un paiement.');
        }
        
        $contenu = Contenu::findOrFail($request->id_contenu);
        
        // Vérifier si l'utilisateur a déjà un paiement SUCCESS pour ce contenu
        $successPurchase = Paiement::where('id_contenu', $contenu->id_contenu)
            ->where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->first();
            
        if ($successPurchase) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Vous avez déjà acheté ce contenu'
                ], 400);
            }
            
            return redirect()->route('contenus.show', $contenu->id_contenu)
                ->with('info', 'Vous avez déjà acheté ce contenu');
        }
        
        try {
            // Configuration FedaPay
            $environment = config('fedapay.environment', 'sandbox');
            $config = config("fedapay.{$environment}");
            $secretKey = $config['secret_key'];
            
            if (!$secretKey) {
                throw new \Exception('Clé API FedaPay non configurée. Vérifiez votre fichier .env');
            }
            
            $apiUrl = $environment === 'live' 
                ? 'https://api.fedapay.com/v1'
                : 'https://sandbox-api.fedapay.com/v1';
            
            // URL de callback
            $callbackUrl = route('paiement.callback');
            
            // En local, forcer HTTP
            if (app()->environment('local', 'development')) {
                $callbackUrl = str_replace('https://', 'http://', $callbackUrl);
            }
            
            // Données pour la transaction
            $transactionData = [
                'description' => 'Achat contenu: ' . $contenu->titre,
                'amount' => (int) round((float) $contenu->prix), // Montant entier en XOF.
                'currency' => ['iso' => 'XOF'],
                'callback_url' => $callbackUrl,
                'customer' => [
                    'firstname' => $user->prenom,
                    'lastname' => $user->nom,
                    'email' => $user->email,
                ]
            ];
            
            // Ajouter téléphone si disponible
            if ($user->telephone) {
                $transactionData['customer']['phone_number'] = [
                    'number' => $user->telephone,
                    'country' => 'bj'
                ];
            }
            
            Log::info('Création transaction FedaPay', [
                'id_contenu' => $contenu->id_contenu,
                'id_lecteur' => $user->id_utilisateur,
                'montant' => $transactionData['amount'],
            ]);
            
            // 1. Créer la transaction sur FedaPay
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->timeout(30)
              ->post($apiUrl . '/transactions', $transactionData);
            
            $status = $response->status();
            Log::info('Réponse FedaPay reçue', ['status' => $status]);
            
            if (!$response->successful()) {
                throw new \Exception($this->fedapayFailureMessage($response, 'Création de transaction refusée'));
            }
            
            $jsonResponse = $response->json();
            
            if (!isset($jsonResponse['v1/transaction']['id'])) {
                Log::error('Structure de réponse FedaPay invalide', ['response_keys' => array_keys($jsonResponse)]);
                throw new \Exception('Réponse FedaPay invalide: Structure de transaction manquante');
            }
            
            $transaction = $jsonResponse['v1/transaction'];
            $transactionId = $transaction['id'];
            
            // 2. Générer le token de paiement
            Log::info('Génération token pour transaction', ['transaction_id' => $transactionId]);
            
            $tokenResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
                'Content-Type' => 'application/json',
            ])->post($apiUrl . '/transactions/' . $transactionId . '/token');
            
            if (!$tokenResponse->successful()) {
                throw new \Exception($this->fedapayFailureMessage($tokenResponse, 'Génération du lien de paiement refusée'));
            }
            
            $tokenJson = $tokenResponse->json();
            
            if (!isset($tokenJson['token'])) {
                throw new \Exception('Token de paiement non reçu');
            }
            
            $token = $tokenJson['token'];
            
            // Utiliser le domaine propre à l'environnement configuré (sandbox/live).
            $checkoutUrl = $tokenJson['url'] ?? (rtrim($config['checkout_url'], '/') . '/' . $token);
            
            // 4. Créer l'enregistrement du paiement
            // 4. Créer ou mettre à jour l'enregistrement du paiement
            Paiement::updateOrCreate(
                [
                    'id_contenu' => $contenu->id_contenu,
                    'id_lecteur' => $user->id_utilisateur
                ],
                [
                    'id_transaction' => $transactionId,
                    'date_paiement' => now(),
                    'montant' => $contenu->prix,
                    'methode_paiement' => 'fedapay',
                    'statut' => 'pending',
                    'metadata' => json_encode([
                        'contenu_titre' => $contenu->titre,
                        'transaction_id' => $transactionId,
                        'fedapay_currency_id' => $transaction['currency_id'] ?? data_get($transaction, 'currency.id'),
                        'created_at' => now()->toDateTimeString(),
                    ])
                ]
            );
            
            Log::info('Transaction créée avec succès', [
                'transaction_id' => $transactionId,
            ]);
            
            // 5. Retourner la réponse
            // Détecter le type de requête
            $isAjax = $request->expectsJson() || $request->ajax() || $request->header('X-Requested-With') == 'XMLHttpRequest';
            
            if ($isAjax) {
                return response()->json([
                    'success' => true,
                    'checkout_url' => $checkoutUrl,
                    'transaction_id' => $transactionId,
                    'message' => 'Transaction créée avec succès',
                ]);
            }
            
            // Redirection DIRECTE vers FedaPay
            return redirect()->away($checkoutUrl);
            
        } catch (\Exception $e) {
            Log::error('Erreur paiement FedaPay: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            
            // Pour AJAX
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => $e->getMessage()
                ], 500);
            }
            
            // Pour formulaire normal
            return back()->with('error', 'Erreur lors du paiement: ' . $e->getMessage());
        }
    }
    
    // Méthode de paiement direct (simplifiée) - SOLUTION 4
    public function directPayment($id)
    {
        $user = Auth::user();
        
        if (!$user) {
            return redirect()->route('login')
                ->with('warning', 'Veuillez vous connecter pour acheter ce contenu.')
                ->with('redirect', route('paiement.direct', $id));
        }
        
        $contenu = Contenu::findOrFail($id);
        
        // Vérifier si déjà acheté
        $successPurchase = Paiement::where('id_contenu', $contenu->id_contenu)
            ->where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->first();
            
        if ($successPurchase) {
            return redirect()->route('contenus.show', $contenu->id_contenu)
                ->with('info', 'Vous avez déjà acheté ce contenu');
        }
        
        try {
            // Configuration FedaPay
            $environment = config('fedapay.environment', 'sandbox');
            $config = config("fedapay.{$environment}");
            $secretKey = $config['secret_key'];
            
            if (!$secretKey) {
                throw new \Exception('Clé API FedaPay non configurée.');
            }
            
            $apiUrl = $environment === 'live' 
                ? 'https://api.fedapay.com/v1'
                : 'https://sandbox-api.fedapay.com/v1';
            
            // URL de callback
            $callbackUrl = route('paiement.callback');
            
            // Données transaction simplifiées
            $transactionData = [
                'description' => 'Achat: ' . $contenu->titre,
                'amount' => (int) round((float) $contenu->prix), // XOF n'utilise pas de sous-unité dans l'API FedaPay.
                'currency' => ['iso' => 'XOF'],
                'callback_url' => $callbackUrl,
                'customer' => [
                    'firstname' => $user->prenom,
                    'lastname' => $user->nom,
                    'email' => $user->email,
                ]
            ];
            
            // Créer la transaction
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
                'Content-Type' => 'application/json',
            ])->timeout(30)
              ->post($apiUrl . '/transactions', $transactionData);
            
            if (!$response->successful()) {
                throw new \Exception($this->fedapayFailureMessage($response, 'Création de transaction refusée'));
            }
            
            $transaction = $response->json()['v1/transaction'];
            $transactionId = $transaction['id'];
            
            // Générer le token
            $tokenResponse = Http::withHeaders([
                'Authorization' => 'Bearer ' . $secretKey,
            ])->timeout(30)
              ->post($apiUrl . '/transactions/' . $transactionId . '/token');
            
            if (!$tokenResponse->successful()) {
                throw new \Exception($this->fedapayFailureMessage($tokenResponse, 'Génération du lien de paiement refusée'));
            }
            
            $token = $tokenResponse->json()['token'];
            
            $checkoutUrl = $tokenResponse->json('url') ?? (rtrim($config['checkout_url'], '/') . '/' . $token);
            
            Log::info('Paiement direct - URL utilisée', [
                'transaction_id' => $transactionId
            ]);
            
            // Enregistrer le paiement
            // Enregistrer ou mettre à jour le paiement
            Paiement::updateOrCreate(
                [
                    'id_contenu' => $contenu->id_contenu,
                    'id_lecteur' => $user->id_utilisateur
                ],
                [
                    'id_transaction' => $transactionId,
                    'date_paiement' => now(),
                    'montant' => $contenu->prix,
                    'methode_paiement' => 'fedapay',
                    'statut' => 'pending',
                    'metadata' => json_encode([
                        'fedapay_currency_id' => $transaction['currency_id'] ?? data_get($transaction, 'currency.id'),
                        'created_at' => now()->toDateTimeString(),
                    ])
                ]
            );
            
            // Redirection directe
            return redirect()->away($checkoutUrl);
            
        } catch (\Exception $e) {
            Log::error('Erreur paiement direct: ' . $e->getMessage());
            
            return redirect()->route('paiement.page', $id)
                ->with('error', 'Erreur: ' . $e->getMessage());
        }
    }
    
    // Callback après paiement - VERSION CORRIGÉE
    // Callback après paiement - VERSION SIMPLIFIÉE ET FONCTIONNELLE
public function callback(Request $request)
{
    try {
        $transactionId = $request->query('id') ?? $request->query('transaction_id');

        if (! is_scalar($transactionId) || ! preg_match('/^[A-Za-z0-9_-]{1,80}$/D', (string) $transactionId)) {
            return redirect()->route('home')->with('error', 'Transaction ID manquant');
        }
        $transactionId = (string) $transactionId;

        // Ne jamais utiliser ce callback comme proxy d'interrogation de l'API fournisseur.
        $paiement = Paiement::where('id_transaction', $transactionId)->first();
        if (! $paiement) {
            return redirect()->route('home')->with('error', 'Paiement introuvable.');
        }

        // Configuration FedaPay
        $environment = config('fedapay.environment', 'sandbox');
        $config = config("fedapay.{$environment}");
        $secretKey = $config['secret_key'];
        
        if (!$secretKey) {
            throw new \Exception('Clé API FedaPay non configurée');
        }

        $apiUrl = $environment === 'live' 
            ? 'https://api.fedapay.com/v1'
            : 'https://sandbox-api.fedapay.com/v1';

        // Vérifier le statut de la transaction sur FedaPay
        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $secretKey,
            'Accept' => 'application/json',
        ])->get($apiUrl . '/transactions/' . rawurlencode($transactionId));

        if (!$response->successful()) {
            Log::error('Échec de vérification FedaPay', ['status' => $response->status()]);
            throw new \Exception('Impossible de vérifier le statut du paiement');
        }

        $transactionData = $response->json();
        
        // Structure de réponse FedaPay
        $transaction = $transactionData['v1/transaction'] ?? $transactionData;
        $status = $transaction['status'] ?? null;

        Log::info('Statut transaction FedaPay', [
            'transaction_id' => $transactionId,
            'status' => $status,
        ]);

        if (!$status) {
            throw new \Exception('Statut de transaction non trouvé');
        }

        if (! $this->transactionMatchesPayment($transaction, $paiement)) {
            Log::warning('Données de transaction FedaPay incohérentes', ['payment_id' => $paiement->id_paiement]);
            abort(400, 'Les informations du paiement ne correspondent pas à la commande.');
        }

        Log::info('Paiement trouvé', [
            'paiement_id' => $paiement->id_paiement,
            'statut_actuel' => $paiement->statut,
            'id_contenu' => $paiement->id_contenu,
            'id_lecteur' => $paiement->id_lecteur,
        ]);

        // Vérifier si déjà success
        if ($paiement->statut === 'success') {
            Log::info('Paiement déjà en success - doublon de callback');
            return redirect()->route('paiement.receipt', $paiement->id_paiement);
        }

        // Vérifier si l'utilisateur a déjà un paiement success pour ce contenu
        $existingSuccess = Paiement::where('id_contenu', $paiement->id_contenu)
            ->where('id_lecteur', $paiement->id_lecteur)
            ->where('statut', 'success')
            ->where('id_paiement', '!=', $paiement->id_paiement)
            ->exists();

        if ($existingSuccess) {
            $paiement->update([
                'statut' => 'failed',
                'date_paiement' => now(),
                'metadata' => json_encode(array_merge(
                    json_decode($paiement->metadata, true) ?? [],
                    [
                        'callback_received_at' => now()->toDateTimeString(),
                        'transaction_status' => $status,
                        'duplicate_payment' => true,
                    ]
                )),
            ]);

            Log::info('Paiement en doublon détecté et marqué failed');
            
            return redirect()->route('contenus.show', $paiement->id_contenu)
                ->with('info', 'Vous avez déjà acheté ce contenu.');
        }

        // Mettre à jour le statut selon le statut FedaPay
        $newStatus = 'pending';
        $message = 'Paiement en attente';

        if ($status === 'approved') {
            $newStatus = 'success';
            $message = 'Paiement effectué avec succès !';
            
            // Marquer tous les autres paiements en pending comme failed
            Paiement::where('id_contenu', $paiement->id_contenu)
                ->where('id_lecteur', $paiement->id_lecteur)
                ->where('statut', 'pending')
                ->where('id_paiement', '!=', $paiement->id_paiement)
                ->update(['statut' => 'failed']);
                
        } elseif (in_array($status, ['canceled', 'declined', 'failed'])) {
            $newStatus = 'failed';
            $message = 'Paiement échoué ou annulé';
        }

        // Mettre à jour le paiement
        $paiement->update([
            'statut' => $newStatus,
            'date_paiement' => now(),
            'metadata' => json_encode(array_merge(
                json_decode($paiement->metadata, true) ?? [],
                [
                    'callback_received_at' => now()->toDateTimeString(),
                    'transaction_status' => $status,
                    'callback_method' => $request->method(),
                ]
            )),
        ]);

        Log::info('Paiement mis à jour', [
            'paiement_id' => $paiement->id_paiement,
            'ancien_statut' => $paiement->getOriginal('statut'),
            'nouveau_statut' => $newStatus,
        ]);

        // Rediriger avec message approprié
        if ($newStatus === 'success') {
            return redirect()->route('paiement.receipt', $paiement->id_paiement)
                ->with('success', $message);
        } elseif ($newStatus === 'failed') {
            return redirect()->route('paiement.page', $paiement->id_contenu)
                ->with('error', $message);
        } else {
            return redirect()->route('paiement.verify', $transactionId)
                ->with('warning', 'Paiement en attente de confirmation');
        }

    } catch (\Exception $e) {
        Log::error('Erreur callback FedaPay: ' . $e->getMessage());

        return redirect()->route('contenus.index')
            ->with('error', 'Le paiement n’a pas pu être confirmé. Consultez votre historique dans quelques instants.');
    }
}
        
        // Méthode pour vérifier un paiement en attente
        public function verifyPayment($transactionId)
        {
            $user = Auth::user();
            
            if (!$user) {
                return redirect()->route('login')
                    ->with('warning', 'Veuillez vous connecter pour vérifier votre paiement.');
            }
            
            $paiement = Paiement::where('id_transaction', $transactionId)
                ->where('id_lecteur', $user->id_utilisateur)
                ->firstOrFail();

            if (! preg_match('/^[A-Za-z0-9_-]{1,80}$/D', (string) $transactionId)) {
                abort(404);
            }
            
            // Vérifier si le paiement est déjà success
            if ($paiement->statut === 'success') {
                return redirect()->route('paiement.receipt', $paiement->id_paiement);
            }
            
            // Vérifier le statut sur FedaPay
            try {
                $environment = config('fedapay.environment', 'sandbox');
                $config = config("fedapay.{$environment}");
                $secretKey = $config['secret_key'];
                $apiUrl = $environment === 'live' 
                    ? 'https://api.fedapay.com/v1'
                    : 'https://sandbox-api.fedapay.com/v1';
                
                $response = Http::withHeaders([
                    'Authorization' => 'Bearer ' . $secretKey,
                    'Accept' => 'application/json',
                ])->get($apiUrl . '/transactions/' . rawurlencode((string) $transactionId));
                
                if ($response->successful()) {
                    $responseData = $response->json();
                    $transaction = $responseData['v1/transaction'] ?? $responseData;
                    $status = $transaction['status'] ?? null;
                    
                    // Mettre à jour le statut
                    if ($status === 'approved' && $this->transactionMatchesPayment($transaction, $paiement)) {
                        // Vérifier s'il existe déjà un paiement success
                        $existingSuccess = Paiement::where('id_contenu', $paiement->id_contenu)
                            ->where('id_lecteur', $user->id_utilisateur)
                            ->where('statut', 'success')
                            ->where('id_paiement', '!=', $paiement->id_paiement)
                            ->exists();
                        
                        if ($existingSuccess) {
                            $paiement->update(['statut' => 'failed']);
                            return redirect()->route('contenus.show', $paiement->id_contenu)
                                ->with('info', 'Vous avez déjà acheté ce contenu.');
                        }
                        
                        $paiement->update(['statut' => 'success']);
                        
                        return redirect()->route('paiement.receipt', $paiement->id_paiement);
                    }
                }
                
                return view('user.paiements.verify', [
                    'paiement' => $paiement,
                    'contenu' => $paiement->contenu,
                ]);
                
            } catch (\Exception $e) {
                return back()->with('error', 'Erreur lors de la vérification: ' . $e->getMessage());
            }
        }
    
    // Webhook signé, puis transaction revalidée par l'API FedaPay.
    public function webhook(Request $request)
    {
        $environment = config('fedapay.environment', 'sandbox');
        $endpointSecret = config("fedapay.{$environment}.webhook_secret");
        $signature = $request->header('X-FEDAPAY-SIGNATURE');
        if (! $endpointSecret || ! $signature) {
            return response()->json(['message' => 'Webhook non configuré ou signature absente.'], 401);
        }

        try {
            Webhook::constructEvent($request->getContent(), $signature, $endpointSecret);
        } catch (\Throwable $exception) {
            Log::warning('Signature ou contenu du webhook FedaPay invalide.');
            return response()->json(['message' => 'Signature invalide.'], 400);
        }

        $payload = json_decode($request->getContent(), true) ?? [];
        $eventName = $payload['name'] ?? $payload['type'] ?? '';
        $data = $payload['data'] ?? [];
        $object = $data['object'] ?? $data;
        $transactionId = $object['id'] ?? $data['id'] ?? $payload['object_id'] ?? null;

        if (! is_scalar($transactionId) || ! in_array($eventName, ['transaction.approved', 'transaction.declined', 'transaction.canceled'], true)) {
            return response()->json(['received' => true]);
        }

        $paiement = Paiement::where('id_transaction', (string) $transactionId)->first();
        if (! $paiement) {
            return response()->json(['message' => 'Paiement inconnu.'], 404);
        }

        try {
            $transaction = $this->fetchFedaPayTransaction((string) $transactionId);
        } catch (\Throwable $exception) {
            Log::warning('Impossible de confirmer le webhook auprès de FedaPay.', ['payment_id' => $paiement->id_paiement]);
            return response()->json(['message' => 'Vérification fournisseur temporairement indisponible.'], 503);
        }

        if (! $this->transactionMatchesPayment($transaction, $paiement)) {
            Log::warning('Montant ou devise du webhook incohérent.', ['payment_id' => $paiement->id_paiement]);
            return response()->json(['message' => 'Transaction incohérente.'], 400);
        }

        if ($eventName === 'transaction.approved' && ($transaction['status'] ?? null) === 'approved') {
            DB::transaction(function () use ($paiement) {
                $lockedPayment = Paiement::whereKey($paiement->id_paiement)->lockForUpdate()->first();
                if (! $lockedPayment || $lockedPayment->statut === 'success') {
                    return;
                }

                $alreadyPurchased = Paiement::where('id_contenu', $lockedPayment->id_contenu)
                    ->where('id_lecteur', $lockedPayment->id_lecteur)
                    ->where('statut', 'success')
                    ->where('id_paiement', '!=', $lockedPayment->id_paiement)
                    ->exists();

                if (! $alreadyPurchased) {
                    $lockedPayment->update([
                        'statut' => 'success',
                        'date_paiement' => now(),
                    ]);
                }
            });
        } elseif (in_array($eventName, ['transaction.declined', 'transaction.canceled'], true)
            && in_array($transaction['status'] ?? null, ['declined', 'canceled', 'failed'], true)) {
            Paiement::whereKey($paiement->id_paiement)->where('statut', 'pending')->update(['statut' => 'failed']);
        }

        return response()->json(['received' => true]);
    }

    private function fetchFedaPayTransaction(string $transactionId): array
    {
        $environment = config('fedapay.environment', 'sandbox');
        $provider = config("fedapay.{$environment}");
        $secretKey = $provider['secret_key'] ?? null;
        if (! $secretKey) {
            throw new \RuntimeException('Clé API FedaPay absente.');
        }

        $apiUrl = $provider['api_url'] ?? ($environment === 'live'
            ? 'https://api.fedapay.com/v1'
            : 'https://sandbox-api.fedapay.com/v1');
        $response = Http::withToken($secretKey)->acceptJson()->timeout(15)
            ->get(rtrim($apiUrl, '/') . '/transactions/' . rawurlencode($transactionId));

        if (! $response->successful()) {
            throw new \RuntimeException('FedaPay n’a pas confirmé la transaction.');
        }

        $data = $response->json();
        return $data['v1/transaction'] ?? $data;
    }

    private function transactionMatchesPayment(array $transaction, Paiement $paiement): bool
    {
        if ((int) ($transaction['amount'] ?? -1) !== (int) round((float) $paiement->montant)) {
            return false;
        }

        $currency = data_get($transaction, 'currency.iso', $transaction['currency'] ?? null);
        if (is_string($currency) && $currency !== '') {
            return strtoupper($currency) === 'XOF';
        }

        // FedaPay's transaction API may return currency_id without expanding
        // the currency object. The transaction was created by this app with
        // XOF; compare the opaque ID when we recorded it at creation time.
        $currencyId = $transaction['currency_id'] ?? data_get($transaction, 'currency.id');
        if ($currencyId === null) {
            return false;
        }

        $expectedCurrencyId = data_get($paiement->metadata, 'fedapay_currency_id');
        return $expectedCurrencyId === null
            || hash_equals((string) $expectedCurrencyId, (string) $currencyId);
    }
    
    private function fedapayFailureMessage(HttpResponse $response, string $action): string
    {
        if ($response->status() === 401) {
            return 'FedaPay refuse la clé API utilisée. Vérifiez dans le tableau de bord que la clé secrète sandbox est active et correspond à FEDAPAY_ENVIRONMENT=sandbox.';
        }

        $providerMessage = $response->json('message');

        return $action . ($providerMessage
            ? ': ' . $providerMessage
            : ' (HTTP ' . $response->status() . ').');
    }

    // Historique des achats
    public function purchaseHistory()
    {
        $user = Auth::user();
        
        $purchases = Paiement::where('id_lecteur', $user->id_utilisateur)
            ->where('statut', 'success')
            ->with(['contenu.type', 'contenu.auteur', 'contenu.medias'])
            ->orderBy('date_paiement', 'desc')
            ->paginate(20);

        $totalDepense = (float) Paiement::where('id_lecteur', $user->id_utilisateur)->where('statut', 'success')->sum('montant');
        $nombreAchats = (int) Paiement::where('id_lecteur', $user->id_utilisateur)->where('statut', 'success')->distinct('id_contenu')->count('id_contenu');
            
        return view('user.paiements.history', compact('purchases', 'totalDepense', 'nombreAchats'));
    }

    public function receipt($paiementId)
    {
        $paiement = Paiement::with(['contenu.auteur', 'lecteur'])
            ->where('id_paiement', $paiementId)
            ->where('id_lecteur', Auth::user()->id_utilisateur)
            ->where('statut', 'success')
            ->firstOrFail();

        return view('user.paiements.receipt', compact('paiement'));
    }
}
