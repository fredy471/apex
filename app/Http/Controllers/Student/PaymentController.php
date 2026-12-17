<?php

namespace App\Http\Controllers\Student;

use App\Enums\PaymentStatus;
use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Services\EnrollmentBalance;
use App\Services\FedaPayService;
use App\Services\PaymentService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        $payments = Payment::query()
            ->whereHas('enrollment', fn($query) => $query->where('student_id', $student->id))
            ->with('enrollment.trainingSession.training')
            ->latest('payment_date')
            ->latest('id')
            ->paginate(15);

        $pending = Payment::query()
            ->whereHas('enrollment', fn($query) => $query->where('student_id', $student->id))
            ->where('status', PaymentStatus::EN_ATTENTE)
            ->sum('amount');

        $validated = $student->payments()
            ->where('payments.status', PaymentStatus::VALIDE)
            ->sum('payments.amount');

        return view('student.payments.index', compact('payments', 'validated', 'pending'));
    }

    public function create(Request $request, string $course): View|RedirectResponse
    {
        $enrollment = $this->enrollment($request, $course);

        // Un paiement est déjà en cours : on y retourne au lieu d'en refuser un second
        $pending = $enrollment->payments()->where('status', PaymentStatus::EN_ATTENTE->value)->latest('id')->first();

        if ($pending) {
            return redirect()->route('student.payments.show', $pending->id);
        }

        $enrollment->load('trainingSession.training');

        return view('student.payments.create', [
            'enrollment' => $enrollment,
            'balance' => EnrollmentBalance::of($enrollment),
        ]);
    }

    public function store(Request $request, string $course, PaymentService $payments): RedirectResponse
    {
        $enrollment = $this->enrollment($request, $course);   // jamais d'identifiant d'inscription pris dans la requête

        $data = $request->validate(['amount' => ['required', 'integer', 'min:1']]);   // le seul champ libre

        try {
            $payment = $payments->start($enrollment, (int) $data['amount']);
        } catch (\DomainException $e) {
            return back()->withInput()->with('error', $e->getMessage());
        }

        return redirect()->route('student.payments.show', $payment->id);
    }


    public function show(Request $request, string $payment, FedaPayService $fedapay): View|RedirectResponse
    {
        $ownedPayment = $this->ownPayment($request, $payment);

        $integrationError = $fedapay->configurationError();
        $paymentUrl = null;

        if ($ownedPayment->status !== PaymentStatus::EN_ATTENTE) {
            return redirect()->route('student.payments.index')
                ->with('info', 'Ce paiement n\'est plus en attente');
        }


        if (! $integrationError) {

            try {
                $paymentUrl = DB::transaction(function () use (
                    $ownedPayment,
                    $fedapay
                ) {
                    $lockedPayment = Payment::whereKey($ownedPayment->id)
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($lockedPayment->status !== PaymentStatus::EN_ATTENTE) {
                        return null;
                    }

                    return $fedapay->createTransaction(
                        $lockedPayment
                    )['payment_url'];
                });
            } catch (\Throwable $e) {
                Log::error('Impossible de préparer le paiement FedaPay', [
                    'payment_id' => $ownedPayment->id,
                    'error' => $e->getMessage(),
                ]);

                $integrationError = 'Impossible de préparer le paiement. Veuillez réessayer.';
            }
        }

        $payment = $ownedPayment->load(
            'enrollment.trainingSession.training'
        );

        return view('student.payments.show', compact(
            'payment',
            'paymentUrl',
            'integrationError'
        ));
    }

    public function status(Request $request, string $payment, PaymentService $payments): JsonResponse
    {
        $result = $payments->confirm($this->ownPayment($request, $payment));

        return response()->json(['status' => $result->status->value]);
    }

    public function returned(Request $request, string $payment): View
    {
        $model = $this->ownPayment($request, $payment);

        return view('student.payments.callback', [
            'payment' => $model,
        ]);
    }

    public function failed(Request $request, string $payment): RedirectResponse
    {
        Log::info('Retour FedaPay (échec)', ['query' => $request->query()]);

        return redirect()->route('student.payments.show', $this->ownPayment($request, $payment)->id)
            ->with('error', 'Le paiement n\'a pas abouti. Vous pouvez réessayer.');
    }

    /** L'inscription d'un autre étudiant donne une 404, sans révéler que l'identifiant existe. */
    private function enrollment(Request $request, string $id): Enrollment
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        return $student->enrollments()->active()->findOrFail($id);
    }

    private function ownPayment(Request $request, string $id): Payment
    {
        $student = $request->user()->student;
        abort_unless($student, 403);

        return Payment::whereHas('enrollment', fn($q) => $q->where('student_id', $student->id))->findOrFail($id);
    }
}
