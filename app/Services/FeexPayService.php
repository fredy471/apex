<?php

namespace App\Services;

use App\Models\Payment;
use Feexpay\FeexpayPhp\FeexpayClass;
use Illuminate\Http\Request;

class FeexPayService
{
    public function configurationError(): ?string
    {
        $shopId = trim((string) config('services.feexpay.shop_id'));
        $apiKey = trim((string) config('services.feexpay.api_key'));
        $mode = strtoupper(trim((string) config('services.feexpay.mode', 'SANDBOX')));

        if ($shopId === '' || $apiKey === '') {
            return 'Les identifiants FeexPay ne sont pas configurés.';
        }

        if (! in_array($mode, ['SANDBOX', 'LIVE'], true)) {
            return 'Le mode FeexPay doit être SANDBOX ou LIVE.';
        }

        return null;
    }

    private function client(string $callbackUrl): FeexpayClass
    {
        return new FeexpayClass(
            config('services.feexpay.shop_id'),
            config('services.feexpay.api_key'),
            $callbackUrl,
            config('services.feexpay.mode', 'SANDBOX'),
        );
    }

    /** Vérifie la signature d'une notification, selon la méthode officielle de FeexPay. */
    public function isValidWebhook(Request $request): bool
    {
        $secret = (string) config('services.feexpay.webhook_secret');
        $timestamp = (string) $request->header('X-FeexPay-Timestamp');
        $deliveryId = (string) $request->header('X-FeexPay-Delivery-Id');
        $header = (string) $request->header('X-FeexPay-Signature');

        // Sans clé configurée ou sans un des en-têtes, on refuse : une clé vide donnerait une signature prévisible
        if ($secret === '' || $deliveryId === '' || $header === '' || ! is_numeric($timestamp)) {
            return false;
        }

        // Notification trop ancienne (ou horloge très décalée) : refus, pour empêcher le rejeu
        if (abs(time() - (float) $timestamp) > 300) {
            return false;
        }

        // Le corps doit être brut : jamais un JSON décodé puis réencodé
        $expected = hash_hmac('sha256', $timestamp.'.'.$deliveryId.'.'.$request->getContent(), $secret);

        foreach (explode(',', $header) as $entry) {
            $candidate = preg_replace('/^v1=/', '', trim($entry));

            if (hash_equals($expected, $candidate)) {   // comparaison en temps constant
                return true;
            }
        }

        return false;
    }

    /** HTML du bouton pour ce paiement. init() écrit directement dans la sortie : on la capture. */
    public function buttonHtml(Payment $payment, string $containerId, string $successUrl, string $errorUrl): string
    {
        $client = $this->client($successUrl);

        try {
            $client->error_callback_url = $errorUrl;   // facultatif : sans effet si la propriété n'est pas accessible
        } catch (\Error) {
        }

        ob_start();

        try {
            // Valeurs fabriquées par nous (entier, UUID, libellé fixe) : insérées sans échappement dans le JavaScript
            $client->init((int) $payment->amount, $containerId, false, '', 'Frais de formation', $payment->reference);
        } finally {
            $html = (string) ob_get_clean();
        }

        return $html;
    }

    /** Retourne ['state' => 'successful'|'failed'|'pending', 'amount' => ?int]. Dans le doute : « pending ». */
    public function getPaymentStatus(string $reference): array
    {
        try {
            $raw = $this->client(url('/'))->getPaiementStatus($reference);
        } catch (\Throwable $e) {
            report($e);

            return ['state' => 'pending', 'amount' => null];
        }

        if (! is_array($raw)) {
            return ['state' => 'pending', 'amount' => null];
        }

        return [
            'state' => match (strtoupper((string) ($raw['status'] ?? ''))) {
                'SUCCESSFUL' => 'successful',
                'FAILED' => 'failed',
                default => 'pending',
            },
            'amount' => isset($raw['amount']) && is_numeric($raw['amount']) ? (int) $raw['amount'] : null,
        ];
    }
}
