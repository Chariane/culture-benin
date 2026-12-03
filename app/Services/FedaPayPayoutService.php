<?php

namespace App\Services;

use App\Models\Utilisateur;
use App\Models\Versement;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class FedaPayPayoutService
{
    private string $baseUrl;
    private string $secretKey;

    public function __construct()
    {
        $environment = config('fedapay.environment', 'sandbox');
        $fedapay = config("fedapay.{$environment}", []);
        $this->secretKey = (string) ($fedapay['secret_key'] ?? '');
        $this->baseUrl = rtrim((string) ($fedapay['api_url'] ?? ($environment === 'live'
            ? 'https://api.fedapay.com/v1'
            : 'https://sandbox-api.fedapay.com/v1')), '/');

        if ($this->secretKey === '') {
            throw new RuntimeException('La clé secrète FedaPay de cet environnement n’est pas configurée.');
        }
    }

    public function send(Versement $versement, Utilisateur $destinataire): array
    {
        $payoutId = $versement->fedapay_payout_id;
        if (!$payoutId) {
            $phone = self::normalizeBeninPhone((string) $versement->telephone_destinataire);
            if (!$phone) {
                throw new RuntimeException('Le numéro Mobile Money doit être un numéro béninois valide avec 8 chiffres.');
            }
            $customer = [
                'firstname' => $destinataire->prenom,
                'lastname' => $destinataire->nom,
                'email' => $destinataire->email,
                'phone_number' => ['number' => $phone, 'country' => 'bj'],
            ];

            $response = $this->request()->post("{$this->baseUrl}/payouts", [
                'amount' => (int) $versement->montant,
                'currency' => ['iso' => 'XOF'],
                'mode' => $versement->mode_fedapay,
                'customer' => $customer,
                'description' => 'Danxomè - versement ' . $versement->id_versement,
            ]);

            if ($response->failed()) {
                Log::warning('FedaPay payout creation rejected', ['status' => $response->status(), 'versement_id' => $versement->id_versement]);
                throw new RuntimeException($this->messageFromResponse($response->json(), 'FedaPay a refusé la création du versement.'));
            }

            $payout = $this->unwrap($response->json());
            $payoutId = $payout['id'] ?? null;
            if (!$payoutId) {
                throw new RuntimeException('FedaPay n’a pas renvoyé de référence de versement.');
            }

            $versement->forceFill([
                'fedapay_payout_id' => (string) $payoutId,
                'fedapay_statut' => $payout['status'] ?? 'pending',
                'reference' => (string) $payoutId,
            ])->save();
        }

        $startResponse = $this->request()->put("{$this->baseUrl}/payouts/start", [
            'payouts' => [['id' => $payoutId]],
        ]);

        if ($startResponse->failed()) {
            Log::warning('FedaPay payout start rejected', ['status' => $startResponse->status(), 'versement_id' => $versement->id_versement, 'payout_id' => $payoutId]);
            throw new RuntimeException($this->messageFromResponse($startResponse->json(), 'FedaPay a créé le versement mais n’a pas pu démarrer le transfert.'));
        }

        $started = $this->unwrap($startResponse->json());
        $status = (string) ($started['status'] ?? 'processing');
        $versement->forceFill([
            'fedapay_statut' => $status,
            'statut' => $this->localStatus($status),
            'date_traitement' => now(),
            'date_versement' => $status === 'sent' ? now() : null,
            'erreur_fedapay' => null,
        ])->save();

        return ['status' => $status, 'payout_id' => (string) $payoutId];
    }

    /** Normalize common Benin phone formats to the E.164 format expected by FedaPay. */
    public static function normalizeBeninPhone(string $value): ?string
    {
        $digits = preg_replace('/\D+/', '', $value) ?? '';
        if (str_starts_with($digits, '00229')) {
            $digits = substr($digits, 2);
        }
        if (str_starts_with($digits, '229')) {
            $digits = substr($digits, 3);
        }
        if (!preg_match('/^\d{8}$/', $digits)) {
            return null;
        }

        return '+229' . $digits;
    }

    public function refresh(Versement $versement): string
    {
        if (!$versement->fedapay_payout_id) {
            throw new RuntimeException('Aucune référence FedaPay n’est associée à ce versement.');
        }

        $response = $this->request()->get("{$this->baseUrl}/payouts/{$versement->fedapay_payout_id}");
        if ($response->failed()) {
            throw new RuntimeException($this->messageFromResponse($response->json(), 'Impossible de vérifier le statut auprès de FedaPay.'));
        }

        $payout = $this->unwrap($response->json());
        $status = (string) ($payout['status'] ?? 'pending');
        $versement->forceFill([
            'fedapay_statut' => $status,
            'statut' => $this->localStatus($status),
            'date_versement' => $status === 'sent' ? ($versement->date_versement ?? now()) : null,
            'erreur_fedapay' => $status === 'failed' ? 'FedaPay signale un transfert échoué.' : null,
        ])->save();

        return $status;
    }

    private function request()
    {
        return Http::withToken($this->secretKey)->acceptJson()->asJson()->timeout(25);
    }

    private function unwrap(?array $data): array
    {
        if (!is_array($data)) return [];
        foreach (['v1/payout', 'payout', 'data'] as $key) {
            if (isset($data[$key]) && is_array($data[$key])) return $data[$key];
        }
        return $data;
    }

    private function localStatus(string $status): string
    {
        return match ($status) {
            'sent' => 'sent',
            'failed' => 'failed',
            default => 'processing',
        };
    }

    private function messageFromResponse(?array $body, string $fallback): string
    {
        $message = data_get($body, 'message') ?? data_get($body, 'errors.0.message');
        if (!is_string($message) || $message === '') {
            return $fallback;
        }

        if (str_contains(mb_strtolower($message), 'scope payout')) {
            return 'La clé FedaPay utilisée n’a pas le droit « payout ». Demandez l’activation des versements (payouts) à FedaPay, puis configurez une clé autorisée dans le même environnement. Le transfert n’est pas confirmé.';
        }

        return mb_substr($message, 0, 500);
    }
}
