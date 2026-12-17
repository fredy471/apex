<?php

namespace App\Services;

use App\Models\Payment;
use FedaPay\FedaPay;
use FedaPay\Transaction;
use App\Enums\PaymentStatus;
use Illuminate\Support\Facades\Log;

class FedaPayService
{
    public function __construct()
    {
        FedaPay::setApiKey(config('services.fedapay.secret_key'));

        FedaPay::setEnvironment(
            config('services.fedapay.environment', 'sandbox')
        );
    }

    public function configurationError(): ?string
    {
        if (
            empty(config('services.fedapay.public_key')) ||
            empty(config('services.fedapay.secret_key'))
        ) {
            return 'Les identifiants FedaPay ne sont pas configurés.';
        }

        if (! in_array(
            config('services.fedapay.environment'),
            ['sandbox', 'live'],
            true
        )) {
            return 'Environnement FedaPay invalide.';
        }

        return null;
    }

    /**
     * Crée ou récupère la transaction associée au paiement Apex.
     */
    public function createTransaction(Payment $payment): array
    {
        $payment->loadMissing(
            'enrollment.student.user'
        );

        if ($payment->fedapay_transaction_id) {
            $transaction = Transaction::retrieve(
                $payment->fedapay_transaction_id
            );
        } else {
            $user = $payment->enrollment->student->user;

            $transaction = Transaction::create([
                'description' => 'Frais de formation Apex',
                'amount' => (int) $payment->amount,
                'currency' => ['iso' => 'XOF'],
                'callback_url' => route(
                    'student.payments.return',
                    $payment->id
                ),
                'customer' => [
                    'firstname' => $user->first_name,
                    'lastname' => $user->last_name,
                    'email' => $user->email,
                ],
            ]);

            $payment->forceFill([
                'fedapay_transaction_id' => (string) $transaction->id,
            ])->save();
        }

        $token = $transaction->generateToken();

        return [
            'transaction_id' => (string) $transaction->id,
            'payment_url' => $token->url,
        ];
    }

    /**
     * Vérifie le statut auprès de FedaPay.
     */


    public function getPaymentStatus(string $reference): array
    {
        try {
            $transaction = Transaction::retrieve($reference);

            $state = match ($transaction->status) {
                'approved', 'transferred' => PaymentStatus::VALIDE,
                'declined', 'canceled' => PaymentStatus::REJETE,
                default => PaymentStatus::EN_ATTENTE,
            };

            return [
                'state' => $state,
                'amount' => is_numeric($transaction->amount)
                    ? (int) $transaction->amount
                    : null,
            ];
        } catch (\Throwable $e) {
            \Illuminate\Support\Facades\Log::error(
                'Erreur vérification FedaPay',
                [
                    'transaction_id' => $reference,
                    'error' => $e->getMessage(),
                ]
            );

            return [
                'state' => PaymentStatus::EN_ATTENTE,
                'amount' => null,
            ];
        }
    }
}
