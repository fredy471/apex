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
    public function __construct(private readonly FeexPayService $feexpay) {}

    /** Applique les règles 1 à 5 et 10, puis crée un paiement « en attente ». Le montant est fixé ici, pas par le navigateur. */
    public function start(Enrollment $enrollment, int $amount): Payment
    {
        return DB::transaction(function () use ($enrollment, $amount) {
            // Verrou sur l'inscription : deux demandes simultanées passent l'une après l'autre
            $locked = Enrollment::active()->whereKey($enrollment->id)->lockForUpdate()->first();

            if (! $locked) {                                                         // règle 1
                throw new \DomainException('Seules les inscriptions actives peuvent recevoir des paiements.');
            }

            $balance = EnrollmentBalance::of($locked);

            if ($balance->isSettled()) {                                             // règle 10
                throw new \DomainException('Cette inscription est déjà soldée.');
            }
            if ($balance->pending > 0) {
                throw new \DomainException('Un paiement est déjà en cours pour cette inscription. Attendez son résultat.');
            }
            if ($amount <= 0) {                                                      // règle 4
                throw new \DomainException('Le montant doit être supérieur à zéro.');
            }
            if ($amount > $balance->remaining()) {                                   // règle 5
                throw new \DomainException('Le montant dépasse le solde restant (' . number_format($balance->remaining(), 0, ',', ' ') . ' FCFA).');
            }
            if ($amount < $balance->minimumNext()) {                                 // règles 2 et 3
                throw new \DomainException('Le premier paiement doit être d\'au moins ' . number_format($balance->minimumNext(), 0, ',', ' ') . ' FCFA (50 % du montant total).');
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

    /** Règles 5 et 8 : confirmation unique. Seule la réponse de FeexPay fait foi. */
    public function confirm(Payment $payment, ?string $reportedReference = null): Payment
    {
        if ($payment->status !== PaymentStatus::EN_ATTENTE) {
            return $payment;                                   // règle 8 : déjà traité
        }

        // La référence la plus récente (notification signée, retour du navigateur) passe avant l'ancienne :
        // l'étudiant peut retenter dans le modal, ce qui crée une nouvelle transaction FeexPay
        $reference = $reportedReference ?: $payment->feexpay_reference;

        if (! $reference) {
            return $payment;
        }

        $result = $this->feexpay->getPaymentStatus($reference);

        if ($result['state'] !== 'successful') {
            return $payment;                                   // échoué ou en attente : on n'agit pas
        }

        try {
            return DB::transaction(function () use ($payment, $reference, $result) {
                $locked = Payment::whereKey($payment->id)->lockForUpdate()->firstOrFail();

                if ($locked->status !== PaymentStatus::EN_ATTENTE) {
                    return $locked;                            // confirmé entre-temps par une autre requête
                }

                $enrollment = Enrollment::whereKey($locked->enrollment_id)->lockForUpdate()->firstOrFail();

                $exactAmount = $result['amount'] === (int) $locked->amount;
                $fitsBalance = (int) $locked->amount <= EnrollmentBalance::of($enrollment)->remaining();   // règle 5, revérifiée

                if (! $exactAmount || ! $fitsBalance) {
                    Log::critical('Paiement encaissé mais non appliqué : régularisation à traiter', [
                        'payment_id' => $locked->id,
                        'feexpay_reference' => $reference,
                    ]);

                    return tap($locked, fn($p) => $p->forceFill(['status' => PaymentStatus::REJETE, 'feexpay_reference' => $reference])->save());
                }

                return tap($locked, fn($p) => $p->forceFill([
                    'status' => PaymentStatus::VALIDE,
                    'feexpay_reference' => $reference,
                    'payment_date' => today(),
                ])->save());
            });
        } catch (UniqueConstraintViolationException) {
            // Cette référence FeexPay est déjà liée à un autre paiement : on ne la réutilise pas
            Log::critical('Référence FeexPay déjà utilisée', ['payment_id' => $payment->id, 'feexpay_reference' => $reference]);

            return $payment;
        }
    }

    /** Rattrapage : confirme ce qui peut l'être, puis expire les paiements abandonnés. */
    public function reconcile(Payment $payment): void
    {
        $payment = $this->confirm($payment);

        if ($payment->status === PaymentStatus::EN_ATTENTE && $payment->created_at->lt(now()->subMinutes(30))) {
            $payment->forceFill(['status' => PaymentStatus::REJETE])->save();
            Log::warning('Paiement expiré sans confirmation : vérifier dans le tableau de bord FeexPay qu\'aucun argent n\'a été encaissé', [
                'payment_id' => $payment->id,
            ]);
        }
    }
}
