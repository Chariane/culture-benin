<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\Part\DataPart;

/** Sends Laravel mail through a Google Apps Script web app using HTTPS. */
final class AppsScriptTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $url,
        private readonly string $secret,
        private readonly string $fromName = 'Danxomè',
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $sentMessage): void
    {
        $message = $sentMessage->getOriginalMessage();

        if (! $message instanceof Email) {
            throw new \RuntimeException('Le relais Google accepte uniquement les e-mails Laravel.');
        }

        if (! str_starts_with($this->url, 'https://') || $this->secret === '') {
            throw new \RuntimeException('Le relais e-mail Google n’est pas configuré.');
        }

        $from = $message->getFrom()[0] ?? null;
        $textBody = $this->readBody($message->getTextBody());
        $htmlBody = $this->readBody($message->getHtmlBody());
        $payload = [
            'secret' => $this->secret,
            'to' => $this->formatAddresses($message->getTo()),
            'cc' => $this->formatAddresses($message->getCc()),
            'bcc' => $this->formatAddresses($message->getBcc()),
            'replyTo' => $this->formatAddresses($message->getReplyTo()),
            'subject' => (string) ($message->getSubject() ?? ''),
            'body' => $textBody ?: trim(strip_tags($htmlBody)),
            'htmlBody' => $htmlBody,
            'name' => $from?->getName() ?: $this->fromName,
            'attachments' => $this->attachments($message),
        ];

        if ($payload['to'] === '' && $payload['cc'] === '' && $payload['bcc'] === '') {
            // Some messages have envelope recipients without visible To/Cc/Bcc headers.
            $payload['to'] = $this->formatAddresses($sentMessage->getEnvelope()->getRecipients());
        }

        if ($payload['to'] === '' && $payload['cc'] === '' && $payload['bcc'] === '') {
            throw new \RuntimeException('Le courriel ne contient aucun destinataire.');
        }

        if ($payload['body'] === '') {
            $payload['body'] = ' '; // MailApp requires a plain-text body even for HTML messages.
        }

        try {
            $response = Http::timeout(30)
                ->acceptJson()
                ->asJson()
                ->post($this->url, $payload);
        } catch (\Throwable $exception) {
            throw new \RuntimeException('Impossible de joindre le relais e-mail Google.', previous: $exception);
        }

        $result = $response->json();
        if (! $response->successful() || ! is_array($result) || ($result['ok'] ?? false) !== true) {
            // Translate only allow-listed codes; never expose a raw response or message data.
            $reason = match ($result['error'] ?? null) {
                'unauthorized' => 'Le secret configuré dans Render ne correspond pas à celui du relais Google.',
                'daily_quota_exceeded', 'mail_quota' => 'Le quota quotidien d’envoi du compte Google est atteint.',
                'mail_authorization' => 'Apps Script n’est pas autorisé à envoyer des e-mails. Exécutez authorizeMailApp puis autorisez MailApp.',
                'invalid_request', 'invalid_message', 'invalid_recipient', 'too_many_attachments' => 'Le relais Google a rejeté le format du message.',
                'delivery_failed' => 'Google n’a pas pu envoyer le courriel. Consultez la catégorie d’erreur dans les exécutions Apps Script.',
                default => 'Le relais e-mail Google a refusé le message. Vérifiez son déploiement et sa configuration.',
            };

            throw new \RuntimeException($reason);
        }
    }

    /** @param Address[] $addresses */
    private function formatAddresses(array $addresses): string
    {
        return implode(',', array_map(static fn (Address $address): string => $address->toString(), $addresses));
    }

    private function readBody(mixed $body): string
    {
        if (is_string($body)) {
            return $body;
        }

        if (is_resource($body)) {
            $contents = stream_get_contents($body);
            return is_string($contents) ? $contents : '';
        }

        return '';
    }

    /** @return array<int, array{filename: string, mimeType: string, data: string}> */
    private function attachments(Email $message): array
    {
        return array_values(array_map(function (DataPart $part): array {
            return [
                'filename' => $part->getFilename() ?: 'piece-jointe',
                'mimeType' => $part->getContentType(),
                'data' => base64_encode($this->readBody($part->getBody())),
            ];
        }, array_filter($message->getAttachments(), static fn ($part): bool => $part instanceof DataPart)));
    }

    public function __toString(): string
    {
        return 'google-apps-script';
    }
}
