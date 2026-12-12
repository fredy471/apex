<?php

namespace App\Console\Commands;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\PaymentService;
use Illuminate\Console\Command;

class ReconcilePayments extends Command
{
    /**
     * Execute the console command.
     */
    protected $signature = 'payments:reconcile';

    protected $description = 'Vérifie les paiements FeexPay encore en attente';

    public function handle(PaymentService $payments): int
    {
        Payment::where('status', PaymentStatus::EN_ATTENTE->value)
            ->where('created_at', '<', now()->subMinute())
            ->orderBy('id')->limit(200)->get()
            ->each(fn ($payment) => $payments->reconcile($payment));

        return self::SUCCESS;
    }
}
