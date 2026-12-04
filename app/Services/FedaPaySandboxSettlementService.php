<?php

namespace App\Services;

use App\Models\Utilisateur;
use App\Models\Versement;
use Illuminate\Support\Facades\Http;
use RuntimeException;

/**
 * Sandbox checkout used to record a test settlement in Danxomè's ledger.
 * A standard FedaPay transaction is a merchant payment, not an author payout.
 */
class FedaPaySandboxSettlementService
{
    private string $baseUrl;
    private string $secretKey;

    public function __construct()
    {
        if (config('fedapay.environment') !== 'sandbox') {
            throw new RuntimeException('Le règlement simulé est désactivé hors de l’environnement Sandbox.');
        }

        $sandbox = config('fedapay.sandbox', []);
        $this->secretKey = (string) ($sandbox['secret_key'] ?? '');
        $this->baseUrl = rtrim((string) ($sandbox['api_url'] ?? 'https://sandbox-api.fedapay.com/v1'), '/');

        if ($this->secretKey === '') {
            throw new RuntimeException('La clé secrète FedaPay Sandbox n’est pas configurée.');
        }
    }

    public function checkoutUrl(Versement $settlement, Utilisateur $payer): array
    {
        $callbackUrl = route('admin.versements.sandbox-callback');
        if (app()->environment('local', 'development')) {
            $callbackUrl = preg_replace('/^https:/i', 'http:', $callbackUrl);
        }

        $response = $this->request()->post($this->baseUrl . '/transactions', [
            'description' => 'Danxomè — règlement Sandbox #' . $settlement->id_versement,
            'amount' => (int) $settlement->montant,
            'currency' => ['iso' => 'XOF'],
            'callback_url' => $callbackUrl,
            // The administrator is the test payer; the author is only credited in the local ledger.
            'customer' => [
                'firstname' => $payer->prenom,
                'lastname' => $payer->nom,
                'email' => $payer->email,
            ],
        ]);

        if ($response->failed()) {
            throw new RuntimeException($this->errorMessage($response->json(), 'FedaPay a refusé la création de la transaction Sandbox.'));
        }

        $transaction = $response->json('v1/transaction') ?? $response->json('transaction') ?? $response->json();
        $transactionId = $transaction['id'] ?? null;
        if (!$transactionId) {
            throw new RuntimeException('FedaPay n’a pas renvoyé la référence de transaction.');
        }

        $settlement->forceFill([
            'fedapay_transaction_id' => (string) $transactionId,
            'fedapay_statut' => (string) ($transaction['status'] ?? 'pending'),
            'reference' => 'sandbox:' . $transactionId,
        ])->save();

        $tokenResponse = $this->request()->post($this->baseUrl . '/transactions/' . rawurlencode((string) $transactionId) . '/token');
        if ($tokenResponse->failed()) {
            throw new RuntimeException($this->errorMessage($tokenResponse->json(), 'Impossible de préparer la page de paiement Sandbox.'));
        }

        $tokenData = $tokenResponse->json();
        $token = $tokenData['token'] ?? data_get($tokenData, 'v1/token.token');
        if (!$token) {
            throw new RuntimeException('FedaPay n’a pas renvoyé le jeton de paiement Sandbox.');
        }

        return [
            'transaction_id' => (string) $transactionId,
            'url' => $tokenData['url'] ?? rtrim((string) config('fedapay.sandbox.checkout_url'), '/') . '/' . $token,
        ];
    }

    public function fetchTransaction(string $transactionId): array
    {
        $response = $this->request()->get($this->baseUrl . '/transactions/' . rawurlencode($transactionId));
        if ($response->failed()) {
            throw new RuntimeException('FedaPay n’a pas permis de vérifier le statut de la transaction Sandbox.');
        }

        return $response->json('v1/transaction') ?? $response->json('transaction') ?? $response->json();
    }

    private function request()
    {
        return Http::withToken($this->secretKey)
            ->acceptJson()
            ->asJson()
            ->timeout(30);
    }

    private function errorMessage(array $payload, string $fallback): string
    {
        $message = data_get($payload, 'message')
            ?? data_get($payload, 'v1/errors.0.message')
            ?? data_get($payload, 'errors.0.message');

        return is_string($message) && $message !== '' ? $message : $fallback;
    }
}
