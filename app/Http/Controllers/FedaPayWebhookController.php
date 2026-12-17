<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Services\PaymentService;
use FedaPay\Webhook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use FedaPay\Error\SignatureVerification;
use UnexpectedValueException;

class FedaPayWebhookController extends Controller
{
    public function __invoke(
        Request $request,
        PaymentService $payments
    ) {
        $payload = $request->getContent();

        $signature = $request->header('X-FEDAPAY-SIGNATURE');

        $secret = config('services.fedapay.webhook_secret');

        if (! $secret || ! $signature) {
            Log::warning('Webhook FedaPay : signature ou secret manquant.');

            return response()->json(['message' => 'Unauthorized'], 401);
        }

        try {
            $event = Webhook::constructEvent(
                $payload,
                $signature,
                $secret
            );
        } catch (UnexpectedValueException | SignatureVerification $e) {
            Log::warning('Webhook FedaPay invalide.', [
                'error' => $e->getMessage(),
            ]);

            return response()->json(['message' => 'Invalid webhook'], 400);
        }

        $eventData = $event->__toArray(true);

        // On ne traite que les événements liés aux transactions.
        $eventName = $eventData['name'] ?? $eventData['type'] ?? null;

        $transactionEvents = [
            'transaction.approved',
            'transaction.declined',
            'transaction.canceled',
            'transaction.transferred',
        ];

        if (! in_array($eventName, $transactionEvents, true)) {
            return response()->json(['received' => true]);
        }

        $transactionId = data_get($eventData, 'object_id')
            ?? data_get($eventData, 'object.id')
            ?? data_get($eventData, 'data.object_id')
            ?? data_get($eventData, 'data.object.id');

        if (! is_string($transactionId) && ! is_int($transactionId)) {
            $transactionId = null;
        }

        if ($transactionId === null || (string) $transactionId === '') {
            Log::warning('Webhook FedaPay : identifiant transaction absent.', [
                'event' => $eventName,
                'event_fields' => array_keys($eventData),
                'object_fields' => is_array($eventData['object'] ?? null)
                    ? array_keys($eventData['object'])
                    : [],
                'data_fields' => is_array($eventData['data'] ?? null)
                    ? array_keys($eventData['data'])
                    : [],
            ]);

            return response()->json(['message' => 'Missing transaction ID'], 400);
        }

        $payment = Payment::where(
            'fedapay_transaction_id',
            (string) $transactionId
        )->first();

        if (! $payment) {
            Log::warning('Webhook FedaPay : paiement local introuvable.', [
                'transaction_id' => $transactionId,
                'event' => $eventName,
            ]);

            return response()->json(['received' => true]);
        }

        // PaymentService vérifie le véritable statut auprès de FedaPay.
        $payments->confirm($payment);

        return response()->json(['received' => true]);
    }
}
