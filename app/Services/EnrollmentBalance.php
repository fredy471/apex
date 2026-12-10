<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Enrollment;
use App\Models\Payment;

/** Source unique du solde d'une inscription (montants en francs, entiers). */
final class EnrollmentBalance
{
    public function __construct(
        public readonly int $total,
        public readonly int $paid,      // paiements valides seulement (règles 6 et 7)
        public readonly int $pending,   // paiements en attente : pas comptés dans le réglé
    ) {}

    public static function of(Enrollment $enrollment): self
    {
        $sums = Payment::query()
            ->where('enrollment_id', $enrollment->id)
            ->toBase()
            ->selectRaw('status, SUM(amount) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return new self(
            total: (int) $enrollment->amount,
            paid: (int) ($sums[PaymentStatus::VALIDE->value] ?? 0),
            pending: (int) ($sums[PaymentStatus::EN_ATTENTE->value] ?? 0),
        );
    }

    public function remaining(): int
    {
        return max(0, $this->total - $this->paid);
    }

    /** Règles 9 et 10 : soldée quand il ne reste plus rien à payer. */
    public function isSettled(): bool
    {
        return $this->remaining() === 0;
    }

    /** Règle 2 : « premier paiement » = aucun paiement validé pour l'instant. */
    public function isFirstPayment(): bool
    {
        return $this->paid === 0;
    }

    /** Règles 2 et 3 : 50 % du total (arrondi au franc supérieur) au premier paiement, ensuite 1 franc. */
    public function minimumNext(): int
    {
        return $this->isFirstPayment() ? intdiv($this->total + 1, 2) : 1;
    }
}
