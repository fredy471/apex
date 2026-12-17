<?php

namespace App\Services;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Enrollment;
use App\Models\Payment;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class PaymentService
{
    public function __construct(
        private readonly FedaPayService $fedapay
    ) {}

    /**
     * Crée un paiement en attente après vérification
     * des règles financières.
     */
    public function start(Enrollment $enrollment, int $amount): Payment
    {
        return DB::transaction(function () use ($enrollment, $amount) {

            $locked = Enrollment::active()
                ->whereKey($enrollment->id)
                ->lockForUpdate()
                ->first();

            if (! $locked) {
                throw new \DomainException(
                    'Seules les inscriptions actives peuvent recevoir des paiements.'
                );
            }

            $balance = EnrollmentBalance::of($locked);

            if ($balance->isSettled()) {
                throw new \DomainException(
                    'Cette inscription est déjà soldée.'
                );
            }

            if ($balance->pending > 0) {
                throw new \DomainException(
                    'Un paiement est déjà en cours pour cette inscription. Attendez son résultat.'
                );
            }

            if ($amount <= 0) {
                throw new \DomainException(
                    'Le montant doit être supérieur à zéro.'
                );
            }

            if ($amount > $balance->remaining()) {
                throw new \DomainException(
                    'Le montant dépasse le solde restant ('
                        . number_format($balance->remaining(), 0, ',', ' ')
                        . ' FCFA).'
                );
            }

            if ($amount < $balance->minimumNext()) {
                throw new \DomainException(
                    'Le premier paiement doit être d\'au moins '
                        . number_format($balance->minimumNext(), 0, ',', ' ')
                        . ' FCFA (50 % du montant total).'
                );
            }

            return Payment::query()->forceCreate([
                'enrollment_id' => $locked->id,
                'amount' => $amount,
                'status' => PaymentStatus::EN_ATTENTE,
                'payment_method' => PaymentMethod::MOBILE_MONEY,
                'reference' => (string) Str::uuid(),
                'payment_date' => today(),
            ]);
        });
    }


    /**
     * Vérifie le paiement auprès de FedaPay.
     * Seule la confirmation de l'API fait foi.
     */
    public function confirm(Payment $payment): Payment
    {
        if ($payment->status !== PaymentStatus::EN_ATTENTE) {
            return $payment;
        }
        $reference = $payment->fedapay_transaction_id;

        if (! $reference) {
            return $payment;
        }
        $result = $this->fedapay->getPaymentStatus($reference);
        $state = $result['state'];

        if ($state === PaymentStatus::EN_ATTENTE) {
            return $payment;
        }

        try {
            return DB::transaction(function () use (
                $payment,
                $reference,
                $result,
                $state
            ) {
                $locked = Payment::query()
                    ->whereKey($payment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                // Idempotence : un paiement déjà traité ne doit plus être modifié.
                if ($locked->status !== PaymentStatus::EN_ATTENTE) {
                    return $locked;
                }

                // Un paiement refusé ou annulé par FedaPay.
                if ($state === PaymentStatus::REJETE) {
                    $locked->forceFill([
                        'status' => PaymentStatus::REJETE,
                    ])->save();

                    return $locked;
                }

                // On ne poursuit que si FedaPay confirme la réussite.
                if ($state !== PaymentStatus::VALIDE) {
                    return $locked;
                }

                $enrollment = Enrollment::query()
                    ->whereKey($locked->enrollment_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $exactAmount = $result['amount'] !== null
                    && $result['amount'] === (int) $locked->amount;

                $fitsBalance = (int) $locked->amount
                    <= EnrollmentBalance::of($enrollment)->remaining();

                if (! $exactAmount || ! $fitsBalance) {
                    Log::critical(
                        'Paiement FedaPay approuvé mais anomalie financière détectée.',
                        [
                            'payment_id' => $locked->id,
                            'fedapay_transaction_id' => $reference,
                            'expected_amount' => (int) $locked->amount,
                            'received_amount' => $result['amount'],
                            'fits_balance' => $fitsBalance,
                        ]
                    );

                    // Ne pas déclarer REJETE un paiement réellement encaissé.
                    // Il reste en attente de régularisation manuelle.
                    return $locked;
                }

                $locked->forceFill([
                    'status' => PaymentStatus::VALIDE,
                    'fedapay_transaction_id' => $reference,
                    'payment_date' => today(),
                ])->save();

                return $locked;
            });
        } catch (UniqueConstraintViolationException $e) {
            Log::critical(
                'Transaction FedaPay déjà associée à un autre paiement.',
                [
                    'payment_id' => $payment->id,
                    'fedapay_transaction_id' => $reference,
                    'error' => $e->getMessage(),
                ]
            );

            return $payment;
        }
    }


    /**
     * Rattrapage des paiements en attente.
     */
    public function reconcile(Payment $payment): void
    {
        $this->confirm($payment);
    }
}
