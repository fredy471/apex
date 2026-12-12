<?php

namespace App\Http\Controllers\Webhooks;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\FeexPayService;
use App\Services\PaymentService;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Log;

class FeexPayWebhookController extends Controller
{
    public function __invoke(Request $request, FeexPayService $feexpay, PaymentService $payments): Response
    {
        if (config('services.feexpay.capture')) {
            file_put_contents(storage_path('app/feexpay_last_webhook.json'), json_encode([
                'headers' => collect($request->headers->all())->except(['cookie', 'authorization'])->all(),
                'raw_body' => $request->getContent(),
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
        }

        if (! $feexpay->isValidWebhook($request)) {
            Log::warning('Webhook FeexPay refusé : signature absente ou invalide', ['ip' => $request->ip()]);

            return response()->noContent(401);
        }

        $payload = $request->json()->all();
        $feexpayReference = collect(['reference', 'data.reference', 'transaction.reference'])
            ->map(fn ($key) => data_get($payload, $key))
            ->first(fn ($value) => is_string($value) && $value !== '');

        $payment = $this->findPayment($payload, $feexpayReference);

        Log::info('Webhook FeexPay reçu', [
            'delivery_id' => $request->header('X-FeexPay-Delivery-Id'),
            'champs' => array_keys(Arr::dot($payload)),
            'statut_notifie' => data_get($payload, 'status'),
            'paiement_trouve' => $payment !== null,
            'reference_trouvee' => $feexpayReference !== null,
        ]);

        if ($payment && $feexpayReference) {
            if ($payment->status === PaymentStatus::REJETE) {
                Log::warning('Notification reçue pour un paiement déjà rejeté : vérifier chez FeexPay si de l\'argent a été encaissé', [
                    'payment_id' => $payment->id,
                ]);
            }

            $payments->confirm($payment, $feexpayReference);
        }

        return response()->noContent();
    }

    private function findPayment(array $payload, ?string $feexpayReference): ?Payment
    {
        if ($feexpayReference && ($payment = Payment::where('feexpay_reference', $feexpayReference)->first())) {
            return $payment;
        }

        $uuids = collect(Arr::dot($payload))
            ->filter(fn ($value) => is_string($value))
            ->flatMap(fn ($value) => preg_match_all('/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}/i', $value, $m) ? $m[0] : [])
            ->unique()
            ->take(10)
            ->all();

        return $uuids === [] ? null : Payment::whereIn('reference', $uuids)->first();
    }
}
